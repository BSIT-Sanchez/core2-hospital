<?php
include '../layout/adminLayout.php';

$dischargeFollowupContent = '
<div class="p-6">
  <!-- Breadcrumb -->
  <nav class="flex items-center text-gray-500 text-sm mb-4 flex-wrap gap-1">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span>/</span>
    <span class="font-semibold text-gray-700">Discharge & Follow-up</span>
  </nav>

  <!-- Header -->
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
      <i class="bx bx-log-out-circle text-slate-700 text-3xl"></i> Discharge Records
    </h1>
    <button onclick="openDischargeModal()" class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700">
      <i class="bx bx-plus"></i> Add Record
    </button>
  </div>

  <!-- Table -->
  <div class="bg-white rounded-lg shadow p-4 overflow-x-auto">
    <table class="w-full text-left border border-gray-200">
      <thead class="bg-gray-100">
        <tr>
          <th class="p-3 border">Patient Name</th>
          <th class="p-3 border">Discharge Date</th>
          <th class="p-3 border">Follow-up Date</th>
          <th class="p-3 border">Status</th>
          <th class="p-3 border">Actions</th>
        </tr>
      </thead>
      <tbody id="dischargeTable"></tbody>
    </table>

    <!-- Empty State -->
    <div id="noData" class="hidden text-center py-6 text-gray-500 text-sm">
      No discharge records found.
    </div>
  </div>
</div>

<!-- Modal -->
<div id="dischargeModal" class="fixed inset-0 hidden bg-gray-900 bg-opacity-50 flex justify-center items-center z-50 p-4">
  <div class="bg-white w-full max-w-md rounded-lg shadow-lg p-6 relative">
    <button onclick="closeDischargeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
      <i class="bx bx-x text-2xl"></i>
    </button>
    <h2 class="text-xl font-semibold mb-4">Add / Edit Discharge Record</h2>
    <form id="dischargeForm" class="space-y-4">
      <input type="hidden" id="recordId">
      <div>
        <label class="block text-sm font-medium text-gray-700">Patient Name</label>
        <input type="text" id="patientName" class="w-full border rounded-lg p-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Discharge Date</label>
        <input type="date" id="dischargeDate" class="w-full border rounded-lg p-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Follow-up Date</label>
        <input type="date" id="followUpDate" class="w-full border rounded-lg p-2">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <select id="status" class="w-full border rounded-lg p-2">
          <option value="Scheduled">Scheduled</option>
          <option value="Completed">Completed</option>
          <option value="Pending">Pending</option>
        </select>
      </div>
      <div class="flex justify-end gap-3 mt-4">
        <button type="button" onclick="closeDischargeModal()" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
const API_URL = "../api/discharge_api.php";

// 🟢 Fetch records
async function loadDischarges() {
  const res = await fetch(API_URL);
  const data = await res.json();
  const table = document.getElementById("dischargeTable");
  const noData = document.getElementById("noData");

  table.innerHTML = "";

  if (Array.isArray(data) && data.length > 0) {
    noData.classList.add("hidden");
    data.forEach(item => {
      table.innerHTML += `
        <tr>
          <td class="p-3 border">${item.patient_name}</td>
          <td class="p-3 border">${item.discharge_date}</td>
          <td class="p-3 border">${item.follow_up_date || "-"}</td>
          <td class="p-3 border">
            <span class="px-2 py-1 rounded ${item.status === "Completed" ? "bg-green-100 text-green-700" : item.status === "Pending" ? "bg-yellow-100 text-yellow-700" : "bg-blue-100 text-blue-700"}">${item.status}</span>
          </td>
          <td class="p-3 border flex gap-2">
            <button onclick="editDischarge(${item.id})" class="text-blue-600 hover:underline">Edit</button>
            <button onclick="deleteDischarge(${item.id})" class="text-red-600 hover:underline">Delete</button>
          </td>
        </tr>`;
    });
  } else {
    noData.classList.remove("hidden");
  }
}

// 🟢 Modal controls
function openDischargeModal() {
  document.getElementById("dischargeModal").classList.remove("hidden");
}
function closeDischargeModal() {
  document.getElementById("dischargeModal").classList.add("hidden");
  document.getElementById("dischargeForm").reset();
  document.getElementById("recordId").value = "";
}

// 🟡 Edit record
async function editDischarge(id) {
  const res = await fetch(API_URL);
  const data = await res.json();
  const record = data.find(r => r.id == id);
  if (record) {
    document.getElementById("recordId").value = record.id;
    document.getElementById("patientName").value = record.patient_name;
    document.getElementById("dischargeDate").value = record.discharge_date;
    document.getElementById("followUpDate").value = record.follow_up_date || "";
    document.getElementById("status").value = record.status;
    openDischargeModal();
  }
}

// 🔴 Delete record
async function deleteDischarge(id) {
  if (!confirm("Delete this record?")) return;
  await fetch(API_URL, { method: "DELETE", body: new URLSearchParams({ id }) });
  loadDischarges();
}

// 🟢 Submit form
document.getElementById("dischargeForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  const id = document.getElementById("recordId").value;
  const payload = {
    id: id || null,
    patient_name: document.getElementById("patientName").value,
    discharge_date: document.getElementById("dischargeDate").value,
    follow_up_date: document.getElementById("followUpDate").value,
    status: document.getElementById("status").value
  };
  const method = id ? "PUT" : "POST";
  await fetch(API_URL, {
    method,
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(payload)
  });
  closeDischargeModal();
  loadDischarges();
});

loadDischarges();
</script>
';

adminLayout($dischargeFollowupContent);
?>
