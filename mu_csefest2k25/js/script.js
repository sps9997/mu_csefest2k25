document.addEventListener("DOMContentLoaded", function () {
  const ideathonCheckbox = document.getElementById("ideathon_check");
  const ideathonSection = document.getElementById("ideathon_section");

  ideathonCheckbox.addEventListener("change", function () {
    ideathonSection.style.display = this.checked ? "block" : "none";
  });
});
