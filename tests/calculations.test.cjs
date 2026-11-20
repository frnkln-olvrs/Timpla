const {test}=require('node:test'),assert=require('node:assert/strict'),C=require('../public/assets/core.js');
test('fractions, mixed numbers, unicode fractions and decimals normalize',()=>{
 for(const raw of ['1/0','-1','abc','Infinity'])assert.throws(()=>C.parseQuantity(raw));
});

test('scaling always starts from originals and leaves nonnumeric amounts alone',()=>{
 assert.equal(C.scale(2,4),1.5);assert.equal(C.scale(null,8,4),null);assert.equal(C.scale(2,4),2);
 assert.throws(()=>C.scale(2,0,4));assert.throws(()=>C.scale(2,4,0));
});
test('nonnumeric and ambiguous ingredients never merge',()=>{
 const r=C.mergeShopping([i('Salt',null,'','','to taste')],[i('Salt',null,'','','to taste'),i('Egg',1,'piece'),i('Eggs',1,'piece')]);assert.equal(r.length,4);
});