<?php
include '../layout/adminLayout.php';

$specimenTrackingContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex flex-wrap items-center text-gray-500 text-sm mb-4 gap-1">
    <i class="bx bx-test-tube text-slate-600 text-lg"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span>/</span>
    <span class="text-slate-700 font-medium truncate">Specimen Tracking</span>
  </nav>

  <!-- Page Header -->
  <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
    <div class="flex items-center gap-2 flex-wrap">
      <i class="bx bx-test-tube text-slate-700 text-3xl"></i>
      <h1 class="text-xl sm:text-2xl font-bold text-gray-800 truncate">Specimen Tracking</h1>
    </div>
    <button onclick="openSpecimenModal()" 
      class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap mt-2 sm:mt-0">
      <i class="bx bx-plus"></i> Add Specimen
    </button>
  </div>

  <!-- Specimen Table -->
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4 text-slate-700">Tracked Specimens</h2>
    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg" id="specimenTable">
        <thead class="bg-gray-100">
          <tr>
            <th class="py-3 px-4 border-b text-left">Specimen ID</th>
            <th class="py-3 px-4 border-b text-left">Patient Name</th>
            <th class="py-3 px-4 border-b text-left">Test Type</th>
            <th class="py-3 px-4 border-b text-left">Collection Date</th>
            <th class="py-3 px-4 border-b text-left">Status</th>
            <th class="py-3 px-4 border-b text-left">Actions</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal -->
<div id="specimenModal" class="fixed inset-0 hidden bg-gray-900 bg-opacity-50 flex justify-center items-center z-50 p-4">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md md:max-w-lg lg:max-w-xl">
    <h2 class="text-xl font-bold mb-4">Add/Edit Specimen</h2>
    <form id="specimenForm">
      <input type="hidden" id="specimenId" value="">

      <label class="block mb-2">Patient Name</label>
      <input type="text" id="patientName" class="w-full p-2 border rounded mb-4" placeholder="Enter patient name" required>

      <label class="block mb-2">Test Type</label>
      <input type="text" id="testType" class="w-full p-2 border rounded mb-4" placeholder="Enter test type" required>

      <label class="block mb-2">Collection Date</label>
      <input type="date" id="collectionDate" class="w-full p-2 border rounded mb-4" required>

      <label class="block mb-2">Status</label>
      <select id="status" class="w-full p-2 border rounded mb-4" required>
        <option>Pending</option>
        <option>In Lab</option>
        <option>Completed</option>
      </select>

      <div class="flex justify-end gap-2 flex-wrap">
        <button type="button" onclick="closeSpecimenModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
const apiUrl = "../api/specimens.php";

function openSpecimenModal() {
  document.getElementById("specimenModal").classList.remove("hidden");
}

function closeSpecimenModal() {
  document.getElementById("specimenModal").classList.add("hidden");
  document.getElementById("specimenForm").reset();
  document.getElementById("specimenId").value = "";
}

// Fetch and display specimens
function loadSpecimens() {
  fetch(apiUrl)
    .then(res => res.json())
    .then(data => {
      const tbody = document.querySelector("#specimenTable tbody");
      tbody.innerHTML = "";
      data.forEach(specimen => {
        const tr = document.createElement("tr");
        tr.classList.add("hover:bg-gray-50");
        tr.innerHTML = `
          <td class="py-3 px-4 border-b">${specimen.specimen_id}</td>
          <td class="py-3 px-4 border-b">${specimen.patient_name}</td>
          <td class="py-3 px-4 border-b">${specimen.test_type}</td>
          <td class="py-3 px-4 border-b">${specimen.collection_date}</td>
          <td class="py-3 px-4 border-b">
            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">${specimen.status}</span>
          </td>
          <td class="py-3 px-4 border-b flex flex-wrap gap-2">
            <button class="px-2 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500 flex items-center gap-1" onclick="editSpecimen(${specimen.id})">
              <i class="bx bx-edit"></i> Edit
            </button>
            <button class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 flex items-center gap-1" onclick="deleteSpecimen(${specimen.id})">
              <i class="bx bx-trash"></i> Remove
            </button>
          </td>
        `;
        tbody.appendChild(tr);
      });
    });
}

// Add or Update specimen
document.getElementById("specimenForm").addEventListener("submit", function(e) {
  e.preventDefault();
  const id = document.getElementById("specimenId").value;
  const data = {
    patient_name: document.getElementById("patientName").value,
    test_type: document.getElementById("testType").value,
    collection_date: document.getElementById("collectionDate").value,
    status: document.getElementById("status").value
  };

  let method = "POST";
  let url = apiUrl;

  if(id) {
    method = "PUT";
    data.id = id;
  }

  fetch(url, {
    method: method,
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(data)
  })
  .then(res => res.json())
  .then(res => {
    alert(res.message);
    closeSpecimenModal();
    loadSpecimens();
  });
});

// Edit specimen
function editSpecimen(id) {
  fetch(`${apiUrl}?id=${id}`)
    .then(res => res.json())
    .then(data => {
      const specimen = data[0];
      document.getElementById("specimenId").value = specimen.id;
      document.getElementById("patientName").value = specimen.patient_name;
      document.getElementById("testType").value = specimen.test_type;
      document.getElementById("collectionDate").value = specimen.collection_date;
      document.getElementById("status").value = specimen.status;
      openSpecimenModal();
    });
}

// Delete specimen
function deleteSpecimen(id) {
  if(confirm("Are you sure you want to delete this specimen?")) {
    fetch(`${apiUrl}?id=${id}`, { method: "DELETE" })
      .then(res => res.json())
      .then(res => {
        alert(res.message);
        loadSpecimens();
      });
  }
}

// Load specimens on page load
window.addEventListener("DOMContentLoaded", loadSpecimens);
</script>
';

adminLayout($specimenTrackingContent);
?>
