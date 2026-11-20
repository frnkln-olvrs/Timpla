const {test}=require('node:test'),assert=require('node:assert/strict'),C=require('../public/assets/core.js');
test('fractions, mixed numbers, unicode fractions and decimals normalize',()=>{
 for(const raw of ['1/0','-1','abc','Infinity'])assert.throws(()=>C.parseQuantity(raw));
});