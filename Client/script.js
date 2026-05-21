
function showTab(tabId) {
  document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
  const selected = document.getElementById(tabId);
  if (selected) selected.classList.add('active');
  document.querySelectorAll('.step').forEach(step => step.classList.remove('active'));
  const steps = document.querySelectorAll('.step');
  if (tabId === 'personal' && steps[0]) steps[0].classList.add('active');
  if (tabId === 'location' && steps[1]) steps[1].classList.add('active');
  if (tabId === 'type' && steps[2]) steps[2].classList.add('active');
}
function validatePersonal() {
  const fullname = document.getElementById('fullname');
  const receivername = document.getElementById('receivername');
   const contactnumber = document.getElementById('contactnumber');
  if (fullname && !fullname.checkValidity()) return fullname.reportValidity();
  if (receivername && !receivername.checkValidity()) return receivername.reportValidity();
  if (contactnumber && !contactnumber.checkValidity()) return contactnumber.reportValidity();

  showTab('location');
}
function validatelocation() {
  const ids = ['address-input','region','province','city'];
  for (const id of ids) {
    const field = document.getElementById(id);
    if (field && !field.checkValidity()) return field.reportValidity();
  }
  showTab('type');
}

function validatetype() {
  const animal = document.getElementById('animaltype');
  const qty = document.getElementById('quantity');

    if (animaltype && !animaltype.checkValidity()) return animaltype.reportValidity();
   if (quantity && !quantity.checkValidity()) return quantity.reportValidity();

  goPreview();
}

const cardRadio = document.getElementById('card');
const gcashRadio = document.getElementById('gcash');
const cardDetails = document.getElementById('card-details');
const gcashDetails = document.getElementById('gcash-details');
function togglePaymentDetails() {
  if (!cardRadio || !gcashRadio || !cardDetails || !gcashDetails) return;
  cardDetails.classList.toggle('hidden', !cardRadio.checked);
  gcashDetails.classList.toggle('hidden', !gcashRadio.checked);
}
if (cardRadio) cardRadio.addEventListener('change', togglePaymentDetails);
if (gcashRadio) gcashRadio.addEventListener('change', togglePaymentDetails);

const mobileBtn = document.querySelector('.mobile-menu-btn');
const sidebar = document.querySelector('.sidebar');
const backdrop = document.querySelector('.mobile-backdrop');
if (mobileBtn && sidebar && backdrop) {
  mobileBtn.addEventListener('click', () => { sidebar.classList.toggle('show'); backdrop.classList.toggle('show'); });
  backdrop.addEventListener('click', () => { sidebar.classList.remove('show'); backdrop.classList.remove('show'); });
}
function goPreview() {

  showTab('preview');

  const fullname = document.getElementById('fullname').value;
  const receiver = document.getElementById('receivername').value;
  const contact = document.getElementById('contactnumber').value;

  const address = document.getElementById('address-input').value;
  const region = document.getElementById('region').value;
  const province = document.getElementById('province').value;
  const city = document.getElementById('city').value;
  const landmark = document.getElementById('landmark').value;
  const zipcode = document.getElementById('zipcode').value;

  const animal = document.getElementById('animaltype').value;
  const qty = document.getElementById('quantity').value;


  const priorityEl = document.querySelector('input[name="priority"]');
  const containerEl = document.querySelector('input[name="container"]');

  const priority = priorityEl && priorityEl.checked ? "Yes" : "No";
  const container = containerEl && containerEl.checked ? "Yes" : "No";

  document.getElementById('preview-content').innerHTML = `
    <div class="receipt">

      <div class="row"><span>Client:</span> ${fullname}</div>
      <div class="row"><span>Receiver:</span> ${receiver}</div>
      <div class="row"><span>Contact:</span> ${contact}</div>

      <hr>

      <div class="row"><span>Address:</span> ${address}</div>
      <div class="row"><span>Region:</span> ${region}</div>
      <div class="row"><span>Province:</span> ${province}</div>
      <div class="row"><span>City:</span> ${city}</div>
      <div class="row"><span>Landmark:</span> ${landmark}</div>
      <div class="row"><span>Zip Code:</span> ${zipcode}</div>

      <hr>

      <div class="row"><span>Animal:</span> ${animal}</div>
      <div class="row"><span>Quantity:</span> ${qty}</div>

      <hr>

      <div class="row"><span>Priority:</span> ${priority}</div>
      <div class="row"><span>Container:</span> ${container}</div>

    </div>
  `;
}

const regionSelect = document.getElementById("region");
const provinceSelect = document.getElementById("province");
const citySelect = document.getElementById("city");

let allProvinces = []; // 🔥 cache para di paulit-ulit fetch


// load regions
async function loadRegions() {
  const res = await fetch("../data/all-region.json");
  const data = await res.json();

  const regions = Array.isArray(data) ? data : [data];

  regions.forEach(r => {
    let opt = document.createElement("option");
    opt.value = r.id;
    opt.textContent = r.name?.en;
    regionSelect.appendChild(opt);
  });
}

// preload provinces ONCE
async function loadProvinces() {
  const res = await fetch("../data/all-province.json");
  const data = await res.json();

  allProvinces = Array.isArray(data) ? data : [data];
}

// when region changes → filter provinces
regionSelect.addEventListener("change", function () {
  const selectedRegion = this.value;

  provinceSelect.innerHTML = `<option value="">Select Province</option>`;
  citySelect.innerHTML = `<option value="">Select City</option>`;

  const filtered = allProvinces.filter(p =>
    JSON.stringify(p).includes(selectedRegion)
  );

  filtered.forEach(p => {
    let opt = document.createElement("option");
    opt.value = p.id;
    opt.textContent = p.name?.en;
    provinceSelect.appendChild(opt);
  });
});

let allcity = [];

async function loadcity() {
  const res = await fetch("../data/all-municipality.json");
  const data = await res.json();

  allcity = Array.isArray(data) ? data : [data];
}


// city
provinceSelect.addEventListener("change", function () {
  const selectedProvince = this.value;

  citySelect.innerHTML = `<option value="">Select City</option>`;

  const filtered = allcity.filter(c =>
    JSON.stringify(c).includes(selectedProvince)
  );

  filtered.forEach(c => {
    let opt = document.createElement("option");
    opt.value = c.id;
    opt.textContent = c.name?.en;
    citySelect.appendChild(opt);
  });
});

// init
loadRegions();
loadProvinces();
loadcity();