// expand.js
$('.button_exp').on('keypress click', function(){
  target_name = $(this).attr('id').split('-')[1];
  target_id = '#exp-'.concat(target_name);
  $(target_id).slideToggle();
});


// backToTop.js
document.addEventListener("scroll", handleScroll);
// reference to the button
var scrollToTopBtn = document.querySelector(".backToTopBtn");

function handleScroll() {
  if (document.documentElement.scrollTop > window.innerHeight) {
    // show button
    if(!scrollToTopBtn.classList.contains("showScrollBtn"))
    scrollToTopBtn.classList.add("showScrollBtn")
  } else {
    // hide button
    if(scrollToTopBtn.classList.contains("showScrollBtn"))
    scrollToTopBtn.classList.remove("showScrollBtn")
  }
}

scrollToTopBtn.addEventListener("click", scrollToTop);

function scrollToTop() {
  window.scrollTo({
    top: 0,
    behavior: "smooth"
  });
}
