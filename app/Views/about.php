<section class="container section about-page">
    <p class="eyebrow">ABOUT THE COOK</p>
    <h1>Good food.<br><em>Shared generously.</em></h1>

    <div class="prose">
        <p><?=nl2br(e($settings['about']??''))?></p>
    </div>
    
    <a class="button" href="<?=e(url('recipes'))?>">Explore the cookbook</a>
</section>