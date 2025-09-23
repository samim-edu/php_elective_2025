const burger = document.querySelector(".burger");
const nav = document.querySelector("nav");

burger.addEventListener("click", () => {
  // toggle nav
  nav.classList.toggle("active");

  // toggle icon
  burger.classList.toggle("open");
});

const heartIcons = document.querySelectorAll(".post .fa-heart");
heartIcons.forEach(icon => {
  const span = icon.closest("span.action");
  const post = icon.closest("article.post");
  if (!span || !post || !post.id) return;

  span.addEventListener("click", async event => {
    event.preventDefault();
    event.stopPropagation();

    const isCurrentlyLiked = icon.classList.contains("fa-solid");
    const nextUrl = isCurrentlyLiked
      ? "api-unlike-tweet.php"
      : "api-like-tweet.php";

    const toggle = () => {
      icon.classList.toggle("fa-regular");
      icon.classList.toggle("fa-solid");
    };
    // optimistic
    toggle();

    try {
      const response = await fetch(nextUrl, {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({ post_id: post.id }).toString(),
      });
      if (!response.ok) throw new Error();
      const data = await response.json();
      if (!data || data.ok !== true) throw new Error();
    } catch (_err) {
      // revert on failure
      toggle();
    }
  });
});
