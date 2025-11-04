// Scroll Reveal
const reveals = document.querySelectorAll(".reveal");

window.addEventListener("scroll", () => {
  reveals.forEach((reveal) => {
    if (reveal.getBoundingClientRect().top < window.innerHeight) {
      reveal.classList.add("visible"); // Add visible class for animations
    } else {
      reveal.classList.remove("visible"); // Remove the class when out of view
    }
  });
});

// Function to open URL in the same tab
function openInSameTab(url) {
  window.location.href = url; // Navigate to the URL in the same tab
}
