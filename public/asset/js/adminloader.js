window.addEventListener("load", function () {
  const loader = document.querySelector(".loader-wrapper");

  if (loader) {
    setTimeout(() => {
      loader.classList.add("hide");

      setTimeout(() => {
        loader.remove();
        document.body.classList.remove("loading");
        document.body.classList.add("loaded");
        document.body.style.overflow = "auto";
      }, 500);
    }, 3000);
  } else {
    document.body.classList.remove("loading");
    document.body.classList.add("loaded");
    document.body.style.overflow = "auto";
  }
});
