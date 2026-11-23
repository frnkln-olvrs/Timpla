"""HTTP security and CRUD checks. Use a dedicated development database only.
TIMPLA_TEST_URL=http://127.0.0.1:8000 TIMPLA_TEST_EMAIL=... TIMPLA_TEST_PASSWORD=... python3 tests/http_smoke.py
The server must be running and the owner must already exist. The temporary recipe is removed.
"""
import os, json, re, uuid, urllib.request, urllib.parse, urllib.error, http.cookiejar
from pathlib import Path
BASE=os.environ.get('TIMPLA_TEST_URL','http://127.0.0.1:8000').rstrip('/')
EMAIL=os.environ['TIMPLA_TEST_EMAIL']; PASSWORD=os.environ['TIMPLA_TEST_PASSWORD']
def client(): return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
owner,guest=client(),client()
def request(c,path,data=None,files=None):
    headers={}
    if files:
        boundary='Timpla'+uuid.uuid4().hex; parts=[]
        for key,value in data.items():
            parts.append(('--'+boundary+'\r\nContent-Disposition: form-data; name="'+key+'"\r\n\r\n'+str(value)+'\r\n').encode())
        for key,(filename,content,mime) in files.items():
            parts.extend([('--'+boundary+'\r\nContent-Disposition: form-data; name="'+key+'"; filename="'+filename+'"\r\nContent-Type: '+mime+'\r\n\r\n').encode(),content,b'\r\n'])
        parts.append(('--'+boundary+'--\r\n').encode());body=b''.join(parts);headers['Content-Type']='multipart/form-data; boundary='+boundary
    else: body=urllib.parse.urlencode(data).encode() if data is not None else None
    try: response=c.open(urllib.request.Request(BASE+path,body,headers));return response.status,response.read().decode(errors='replace'),response.geturl()
    except urllib.error.HTTPError as e:return e.code,e.read().decode(errors='replace'),e.url
def token(html):return re.search(r'name="csrf" value="([^"]+)"',html)[1]
def version(html):return re.search(r'name="version" value="(\d+)"',html)[1]
count=0
def check(condition,label):
    global count
    assert condition,label
    count+=1;print('PASS',label)
recipe_id=None
try:
    check(request(guest,'/recipes')[0]==200,'anonymous browsing')
    for route in ['/owner','/owner/recipes/new','/owner/settings','/owner/categories']:
        check(request(guest,route)[0]==403,'guest denied '+route)
    _,login,_=request(owner,'/login')
    check(request(owner,'/login',{'csrf':'invalid','email':EMAIL,'password':PASSWORD})[0]==419,'login CSRF required')
    status,dashboard,_=request(owner,'/login',{'csrf':token(login),'email':EMAIL,'password':PASSWORD})
    check(status==200 and 'Your kitchen.' in dashboard,'owner login')
    _,edit,_=request(owner,'/owner/recipes/new')
    slug='http-test-'+uuid.uuid4().hex[:10]
    recipe={'title':'HTTP <script>alert(1)</script> test','slug':slug,'description':'Test recipe','difficulty':'Easy','prep_minutes':1,'cook_minutes':2,'rest_minutes':0,'servings':4,'serving_label':'people','focal_x':50,'focal_y':50,'csrf':token(edit),'version':0,'intent':'draft','recipe_data':json.dumps({'groups':[{'name':'Main','items':[{'name':'Salt','quantity':'1/2','unit':'tsp','note':'','amount_text':''}]}],'steps':[{'title':'Mix','body':'Mix carefully.','timer_seconds':2,'image_id':None,'image_alt':'','upload_key':'test'}]})}
    status,edit,target=request(owner,'/owner/recipes/new',recipe)
    check(status==200 and '/edit' in target,'create persistent draft')
    recipe_id=int(re.search(r'/recipes/(\d+)/edit',target)[1]);route='/owner/recipes/'+str(recipe_id)
    check(request(guest,'/recipes/'+slug)[0]==404,'draft URL returns 404')
    check(slug not in request(guest,'/recipes?q='+urllib.parse.quote(recipe['title']))[1],'draft absent from search')
    check(request(guest,'/api/recipes?ids='+str(recipe_id))[1]=='[]','draft absent from API')
    check(slug not in request(guest,'/sitemap.xml')[1],'draft absent from sitemap')
    check('&lt;script&gt;' in edit and '<script>alert(1)</script>' not in edit,'stored text escaped')
    recipe.update(csrf=token(edit),version=version(edit),intent='publish')
    status,invalid,_=request(owner,route+'/edit',recipe,{'cover':('x.svg',b'<svg/>','image/svg+xml')})
    check('SVG is not accepted' in invalid,'SVG upload rejected')
    status,edit,_=request(owner,route+'/edit',recipe,{'cover':('cover.jpg',(Path(__file__).parents[1]/'public/assets/placeholder.jpg').read_bytes(),'image/jpeg')})
    check('published' in edit,'publishing succeeds with valid cover')
    check(request(guest,'/recipes/'+slug)[0]==200,'published detail visible')
    check(slug in request(guest,'/sitemap.xml')[1],'published detail in sitemap')
    check(request(guest,route+'/delete',{'csrf':token(edit),'version':version(edit)})[0]==403,'guest cannot delete with owner token')
    check(request(owner,route+'/unpublish',{'csrf':'bad','version':version(edit)})[0]==419,'mutation rejects invalid CSRF')
    request(owner,route+'/unpublish',{'csrf':token(edit),'version':version(edit)})
    check(request(guest,'/recipes/'+slug)[0]==404,'unpublish takes effect')
    _,edit,_=request(owner,route+'/edit')
    request(owner,route+'/delete',{'csrf':token(edit),'version':version(edit)});recipe_id=None
    _,dashboard,_=request(owner,'/owner')
    check(request(owner,'/logout',{'csrf':token(dashboard)})[0]==200,'logout')
    check(request(owner,'/owner')[0]==403,'logout removes owner authorization')
    _,home,_=request(guest,'/')
    check('Guest cookbook' in request(guest,'/guest',{'csrf':token(home)})[1],'Continue as Guest')
    print(str(count)+' HTTP checks passed.')
finally:
    if recipe_id:
        _,edit,_=request(owner,'/owner/recipes/'+str(recipe_id)+'/edit')
        request(owner,'/owner/recipes/'+str(recipe_id)+'/delete',{'csrf':token(edit),'version':version(edit)})
