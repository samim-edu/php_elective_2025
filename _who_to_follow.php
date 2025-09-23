<div class="profile-info">

    <img src="https://placehold.co/40x40?text=<?php _(strtoupper(substr($user["user_first_name"], 0, 2))) ?>" alt="Profile Picture">
    <div class="info-copy">
        <p class="name"><?php _($user["user_first_name"]) ?></p>
        <p class="handle">@<?php _($user["user_email"]) ?></p>
    </div>

    <button class="follow-btn">Follow</button>
</div>