<?php
// Editable examples, not tested original recipes. No nutritional or allergen claims.
$ingredient=static fn(string $name,?float $qty,string $unit='',string $note='',string $text=''):array=>['name'=>$name,'quantity'=>$qty,'unit'=>$unit,'note'=>$note,'amount_text'=>$text];
$step=static fn(string $title,string $body,int $seconds=0):array=>['title'=>$title,'body'=>$body,'timer_seconds'=>$seconds,'image_id'=>null,'image_alt'=>''];
$group=static fn(string $name,array $items):array=>['name'=>$name,'items'=>$items];
$common=['story'=>'Sample content pending owner review. Review ingredient amounts, preparation, and doneness instructions before publishing as your own recipe.','tips'=>'Taste and adjust seasoning to your preference. Timer durations are guides; check the food as it cooks.','substitutions'=>'Adapt ingredients to your preference and check product labels for your own dietary needs.','storage_notes'=>'','source_name'=>'Timpla editable sample content','source_url'=>''];
return [
array_merge($common,[
 'title'=>'Chicken Adobo','slug'=>'chicken-adobo','category'=>'Everyday mains','description'=>'A savory, tangy chicken dish with soy sauce, vinegar, garlic, and bay leaves.','prep_minutes'=>15,'cook_minutes'=>40,'rest_minutes'=>15,'servings'=>4,
 'groups'=>[$group('Chicken',[$ingredient('Chicken pieces',1,'kg'),$ingredient('Oil',1,'tbsp')]),$group('Sauce',[$ingredient('Soy sauce',.25,'cup'),$ingredient('Vinegar',.25,'cup'),$ingredient('Garlic',6,'cloves','crushed'),$ingredient('Water',.5,'cup'),$ingredient('Bay leaves',2,'pieces'),$ingredient('Black pepper',null,'','','to taste')])],
 'steps'=>[$step('Prepare the sauce','Combine soy sauce, vinegar, garlic, water, bay leaves, and pepper in a bowl.'),$step('Brown the chicken','Warm the oil in a pan and lightly brown the chicken on both sides.',300),$step('Simmer','Add the sauce. Bring to a simmer, cover, and cook gently, turning occasionally. Check doneness rather than relying on the timer alone.',1800),$step('Finish','Uncover and reduce the sauce to your liking. Ensure the chicken is fully cooked before serving.')]
]),
array_merge($common,[
 'title'=>'Pork Barbecue','slug'=>'pork-barbecue','category'=>'Weekend favorites','description'=>'Sweet and savory pork skewers for a relaxed afternoon around the grill.','prep_minutes'=>25,'cook_minutes'=>20,'rest_minutes'=>120,'servings'=>6,'serving_label'=>'people',
 'groups'=>[$group('Skewers',[$ingredient('Pork shoulder',1,'kg','thinly sliced')]),$group('Marinade',[$ingredient('Soy sauce',.25,'cup'),$ingredient('Calamansi juice',.25,'cup'),$ingredient('Brown sugar',3,'tbsp'),$ingredient('Garlic',5,'cloves','minced'),$ingredient('Banana ketchup',.5,'cup'),$ingredient('Black pepper',null,'','','to taste')])],
 'steps'=>[$step('Mix and marinate','Mix the marinade ingredients. Reserve a clean portion for basting before adding the raw pork. Cover and marinate the pork in the refrigerator.',7200),$step('Thread the skewers','Thread the marinated pork onto skewers. If using bamboo, soak them before grilling.'),$step('Grill','Grill over moderate heat, turning regularly and brushing only with the clean reserved marinade. Check that the pork is fully cooked before serving.',900)]
]),
array_merge($common,[
 'title'=>'Pancit Bihon','slug'=>'pancit-bihon','category'=>'Everyday mains','description'=>'Rice noodles tossed with colorful vegetables in a savory sauce.','prep_minutes'=>20,'cook_minutes'=>20,'rest_minutes'=>0,'servings'=>4,
 'groups'=>[$group('Noodles & vegetables',[$ingredient('Rice noodles',250,'g'),$ingredient('Cabbage',200,'g','shredded'),$ingredient('Carrot',1,'piece','julienned'),$ingredient('Garlic',3,'cloves','minced'),$ingredient('Onion',1,'piece','sliced'),$ingredient('Oil',2,'tbsp')]),$group('Sauce & garnish',[$ingredient('Vegetable stock',500,'ml'),$ingredient('Soy sauce',2,'tbsp'),$ingredient('Calamansi',4,'pieces'),$ingredient('Black pepper',null,'','','to taste')])],
 'steps'=>[$step('Prepare noodles','Soften the rice noodles according to the package directions, then drain.'),$step('Cook vegetables','Heat the oil. Sauté garlic and onion, then add carrot and cabbage. Cook until just tender.',300),$step('Toss together','Add stock and soy sauce. Add the noodles and toss gently until the liquid is absorbed and the noodles are tender. Add small splashes of water if needed.',420),$step('Serve','Taste, adjust the seasoning, and serve with calamansi.')]
]),
array_merge($common,[
 'title'=>'Garlic Fried Rice','slug'=>'garlic-fried-rice','category'=>'Breakfast & sides','description'=>'Simple garlic rice with crisp golden bits and plenty of savory flavor.','prep_minutes'=>10,'cook_minutes'=>10,'rest_minutes'=>0,'servings'=>3,'serving_label'=>'bowls',
 'groups'=>[$group('Rice',[$ingredient('Cooked rice',3,'cups','chilled and safely stored'),$ingredient('Garlic',6,'cloves','minced'),$ingredient('Oil',2,'tbsp'),$ingredient('Salt',null,'','','to taste')]),$group('Optional topping',[$ingredient('Spring onion',2,'tbsp','sliced')])],
 'steps'=>[$step('Loosen the rice','Break up clumps of chilled rice with a spoon.'),$step('Toast the garlic','Heat oil over medium heat. Add garlic and stir until lightly golden, taking care not to burn it.',120),$step('Fry the rice','Add the rice and stir to coat with garlic oil. Cook until thoroughly heated, stirring and breaking up clumps.',300),$step('Finish','Season with salt and top with spring onion. Serve promptly.')]
]),
array_merge($common,[
 'title'=>'Calamansi Cooler','slug'=>'calamansi-cooler','category'=>'Drinks','description'=>'A bright, citrusy calamansi drink with a sweet-tart finish.','prep_minutes'=>10,'cook_minutes'=>5,'rest_minutes'=>15,'servings'=>4,'serving_label'=>'glasses',
 'groups'=>[$group('Simple syrup',[$ingredient('Sugar',.5,'cup'),$ingredient('Water',125,'ml')]),$group('Drink',[$ingredient('Calamansi juice',125,'ml','strained'),$ingredient('Water',750,'ml','cold'),$ingredient('Ice',null,'','','as needed')])],
 'steps'=>[$step('Make the syrup','Warm the sugar and 125 ml water in a small saucepan, stirring until dissolved.',180),$step('Cool','Let the syrup cool before mixing.',900),$step('Mix and serve','Combine the strained calamansi juice and cold water. Add syrup gradually to taste, then pour over ice.')]
]),
array_merge($common,[
 'title'=>'Chocolate Chip Cookies','slug'=>'chocolate-chip-cookies','category'=>'Something sweet','description'=>'Classic chocolate chip cookies with golden edges and a soft center.','prep_minutes'=>20,'cook_minutes'=>12,'rest_minutes'=>30,'servings'=>12,'serving_label'=>'cookies',
 'groups'=>[$group('Cookie dough',[$ingredient('All-purpose flour',180,'g'),$ingredient('Butter',115,'g','softened'),$ingredient('Brown sugar',100,'g'),$ingredient('White sugar',50,'g'),$ingredient('Egg',1,'piece'),$ingredient('Vanilla extract',1,'tsp'),$ingredient('Baking soda',.5,'tsp'),$ingredient('Salt',.25,'tsp')]),$group('Mix-ins',[$ingredient('Chocolate chips',150,'g')])],
 'steps'=>[$step('Cream and mix','Beat butter and sugars until combined. Mix in the egg and vanilla.'),$step('Make the dough','Stir flour, baking soda, and salt together. Fold into the wet mixture, then add chocolate chips.'),$step('Chill','Cover and chill the dough. Preheat the oven to 175°C and line a baking sheet.',1800),$step('Bake','Scoop into 12 portions, leaving room to spread. Bake until the edges are golden; ovens and portion sizes vary.',720),$step('Cool','Allow cookies to set on the tray before moving to a rack.')]
])
];
