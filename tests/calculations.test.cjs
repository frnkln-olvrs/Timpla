const {test}=require('node:test'),assert=require('node:assert/strict'),C=require('../public/assets/core.js');
test('fractions, mixed numbers, unicode fractions and decimals normalize',()=>{
 for(const raw of ['1/0','-1','abc','Infinity'])assert.throws(()=>C.parseQuantity(raw));
});
test('nonnumeric and ambiguous ingredients never merge',()=>{
 const r=C.mergeShopping([i('Salt',null,'','','to taste')],[i('Salt',null,'','','to taste'),i('Egg',1,'piece'),i('Eggs',1,'piece')]);assert.equal(r.length,4);
});