<?php
include '../layout/adminLayout.php';

$radiologyContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex flex-wrap items-center text-gray-500 text-sm mb-4 gap-1">
    <i class="bx bx-radiation text-slate-600 text-lg"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span>/</span>
    <span class="text-slate-700 font-medium truncate">Radiology</span>
  </nav>

  <!-- Page Header -->
  <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
    <div class="flex items-center gap-2 flex-wrap">
      <i class="bx bx-radiation text-slate-700 text-3xl"></i>
      <h1 class="text-xl sm:text-2xl font-bold text-gray-800 truncate">Radiology</h1>
    </div>
    <button onclick="openRadiologyModal()" 
      class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap mt-2 sm:mt-0">
      <i class="bx bx-plus"></i> Add Radiology Record
    </button>
  </div>

  <!-- Data Table -->
  <div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="min-w-full border border-gray-200" id="radiologyTable">
      <thead class="bg-gray-100 text-gray-700">
        <tr>
          <th class="py-3 px-4 border-b text-left">ID</th>
          <th class="py-3 px-4 border-b text-left">Patient Name</th>
          <th class="py-3 px-4 border-b text-left">Scan Type</th>
          <th class="py-3 px-4 border-b text-left">Date</th>
          <th class="py-3 px-4 border-b text-left">Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div id="radiologyModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
  <div class="bg-white rounded-lg p-6 w-full max-w-md md:max-w-lg lg:max-w-xl">
    <h2 class="text-xl font-bold mb-4">Add/Edit Radiology Record</h2>
    <form id="radiologyForm">
      <input type="hidden" id="recordId">
      <label class="block mb-2 text-gray-700">Patient Name</label>
      <input type="text" id="patientName" class="w-full px-3 py-2 border rounded mb-4" placeholder="Enter patient name" required>
      
      <label class="block mb-2 text-gray-700">Scan Type</label>
      <input type="text" id="scanType" class="w-full px-3 py-2 border rounded mb-4" placeholder="Enter scan type" required>

      <label class="block mb-2 text-gray-700">Scan Date</label>
      <input type="date" id="scanDate" class="w-full px-3 py-2 border rounded mb-4" required>

      <div class="flex justify-end gap-2 flex-wrap">
        <button type="button" onclick="closeRadiologyModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
const apiURL = "../api/radiology.php";

// Load table data
async function loadRadiology() {
  const res = await fetch(apiURL);
  const data = await res.json();
  const tbody = document.querySelector("#radiologyTable tbody");
  tbody.innerHTML = "";
  data.forEach(record => {
    const tr = document.createElement("tr");
    tr.classList.add("hover:bg-gray-50");
    tr.innerHTML = `
      <td class="py-3 px-4 border-b">${record.id}</td>
      <td class="py-3 px-4 border-b">${record.patient_name}</td>
      <td class="py-3 px-4 border-b">${record.scan_type}</td>
      <td class="py-3 px-4 border-b">${record.scan_date}</td>
      <td class="py-3 px-4 border-b flex flex-wrap gap-2">
        <button class="px-2 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500 flex items-center gap-1" onclick="editRecord(${record.id})">Edit</button>
        <button class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 flex items-center gap-1" onclick="deleteRecord(${record.id})">Delete</button>
      </td>
    `;
    tbody.appendChild(tr);
  });
}

// Open modal
function openRadiologyModal() {
  document.getElementById("radiologyModal").classList.remove("hidden");
}

// Close modal
function closeRadiologyModal() {
  document.getElementById("radiologyModal").classList.add("hidden");
  document.getElementById("radiologyForm").reset();
  document.getElementById("recordId").value = "";
}

// Submit form
document.getElementById("radiologyForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  const id = document.getElementById("recordId").value;
  const payload = {
    patient_name: document.getElementById("patientName").value,
    scan_type: document.getElementById("scanType").value,
    scan_date: document.getElementById("scanDate").value
  };
  let method = "POST";
  if(id) {
    payload.id = id;
    method = "PUT";
  }
  const res = await fetch(apiURL, {
    method,
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(payload)
  });
  const result = await res.json();
  if(result.status === "success") {
    closeRadiologyModal();
    loadRadiology();
  } else {
    alert(result.message);
  }
});

// Edit record
async function editRecord(id) {
  const res = await fetch(apiURL + "?id=" + id);
  const data = await res.json();
  const record = data[0];
  document.getElementById("recordId").value = record.id;
  document.getElementById("patientName").value = record.patient_name;
  document.getElementById("scanType").value = record.scan_type;
  document.getElementById("scanDate").value = record.scan_date;
  openRadiologyModal();
}

// Delete record
async function deleteRecord(id) {
  if(confirm("Are you sure you want to delete this record?")) {
    const res = await fetch(apiURL + "?id=" + id, { method: "DELETE" });
    const result = await res.json();
    if(result.status === "success") {
      loadRadiology();
    } else {
      alert(result.message);
    }
  }
}

// Load on page load
loadRadiology();
</script>
';

adminLayout($radiologyContent);
?>
