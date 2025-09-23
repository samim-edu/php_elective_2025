<article class="post" id="post-<?php _($post["post_pk"]) ?>">
    <img src="https://placehold.co/40x40?text=SS" alt="Profile Picture" class="avatar">
    <div class="post-content">
        <div class="post-header">
            <span class="name">Jonas Schmidt</span>
            <span class="handle">@jonass</span> · <span class="time">1d</span>
        </div>
        <p class="text"> <?php _($post["post_message"]) ?></p>
        <?php if (!empty($post["post_image_path"])) { ?>
            <img src="<?php _($post["post_image_path"]) ?>" alt="Post image" class="post-image">
        <?php } ?>
        <div class="post-actions">
            <span class="action" data-post-id="comment-post-<?php _($post["post_pk"]) ?>"><i class="fa-regular fa-comment"></i> 12</span>
            <span class="action" data-post-id="retweet-post-<?php _($post["post_pk"]) ?>"><i class=" fa-solid fa-retweet"></i> 5</span>
            <span class="action" data-post-id="like-post-<?php _($post["post_pk"]) ?>"><i class="fa-regular fa-heart"></i> 87</span>
            <span class="action" data-post-id="views-post-<?php _($post["post_pk"]) ?>"><i class="fa-solid fa-chart-simple"></i> 230</span>
            <span class="action" data-post-id="share-post-<?php _($post["post_pk"]) ?>"><i class="fa-solid fa-share"></i></span>
        </div>
    </div>
</article>