document.addEventListener("DOMContentLoaded", function() {
  const fromSelect = document.querySelector("select[name='source']");
  const toSelect = document.querySelector("select[name='destination']");
  const form = document.querySelector(".search-box");
  const searchRow = document.querySelector(".search-row");

  if (!fromSelect || !toSelect || !form || !searchRow) {
    return;
  }

  const swapBtn = document.createElement("button");
  swapBtn.type = "button";
  swapBtn.innerHTML = "⇄";
  swapBtn.classList.add("swap-btn");

  fromSelect.parentNode.after(swapBtn);

  swapBtn.addEventListener("click", function(e) {
    e.preventDefault();
    const temp = fromSelect.value;
    fromSelect.value = toSelect.value;
    toSelect.value = temp;
  });

  const dateGroup = document.createElement("div");
  dateGroup.classList.add("input-group");

  const label = document.createElement("label");
  label.textContent = "Date of Journey";
  label.setAttribute("for", "journey_date");

  const dateInput = document.createElement("input");
  dateInput.type = "date";
  dateInput.name = "journey_date";
  dateInput.id = "journey_date";
  dateInput.required = true;

  const today = new Date();
  const yyyy = today.getFullYear();
  const mm = String(today.getMonth() + 1).padStart(2, '0');
  const dd = String(today.getDate()).padStart(2, '0');
  const todayStr = `${yyyy}-${mm}-${dd}`;
  
  dateInput.value = todayStr;
  dateInput.min = todayStr;

  dateGroup.appendChild(label);
  dateGroup.appendChild(dateInput);

  const beforeBtn = form.querySelector(".btn");
  form.insertBefore(dateGroup, beforeBtn);
});