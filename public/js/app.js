/* FeedbackHub · Dalia Alotibi: small progressive enhancements */
document.querySelectorAll(".bar i[data-w]").forEach(i => {
  requestAnimationFrame(() => (i.firstElementChild.style.width = Math.min(100, +i.dataset.w) + "%"));
});
const ta = document.querySelector("textarea[name=comment]"), cc = document.getElementById("cc");
if (ta && cc) ta.addEventListener("input", () => (cc.textContent = ta.value.length));
const form = document.getElementById("survey");
if (form) form.addEventListener("submit", e => {
  const missing = [...form.querySelectorAll("fieldset.rate")].filter(f => !f.querySelector("input:checked"));
  if (missing.length) { e.preventDefault(); missing[0].scrollIntoView({ behavior: "smooth", block: "center" }); missing[0].animate([{ transform: "translateX(-6px)" }, { transform: "translateX(6px)" }, { transform: "none" }], 300); }
});
