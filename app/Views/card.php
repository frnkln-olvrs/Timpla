<article class="recipe-card">
    <div class="card-photo">
        <a href="<?=e(url('recipes/'.$card['slug']))?>">
            <img
                src="<?=e(image_url($card['cover_image_id']?(int)$card['cover_image_id']:null,480))?>"
                srcset="<?=e(image_url($card['cover_image_id']?(int)$card['cover_image_id']:null,480))?> 480w, <?=e(image_url($card['cover_image_id']?(int)$card['cover_image_id']:null,1200))?> 1200w"
                sizes="(max-width:640px) 100vw, (max-width:1000px) 50vw, 33vw"
                alt="<?=e($card['cover_alt']?:$card['title'])?>"
                loading="lazy"
                style="object-position:<?= (int)$card['focal_x']?>% <?=(int)$card['focal_y']?>%"
            >
        </a>

        <button
            class="favorite icon-button"
            type="button"
            data-favorite="<?=(int)$card['id']?>"
            aria-label="Save <?=e($card['title'])?> to favorites"
            aria-pressed="false"
        >
            <?=icon('heart')?>
        </button>
    </div>

    <div class="card-content">
        <span class="eyebrow"><?=e($card['category']?:'From the kitchen')?></span>

        <h3>
            <a href="<?=e(url('recipes/'.$card['slug']))?>"><?=e($card['title'])?></a>
        </h3>

        <p class="muted clamp"><?=e($card['description'])?></p>

        <div class="card-meta">
            <span>
                <?=icon('clock')?><?=total_time($card)?> min
            </span>
            <span>
                <?=icon('servings')?><?=e((float)$card['servings'])?> <?=e($card['serving_label'])?>
            </span>
        </div>

        <?php if($card['is_sample']): ?>
            <span class="sample-label">Sample • pending owner review</span>
        <?php endif; ?>
    </div>
</article>