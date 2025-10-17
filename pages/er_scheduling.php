<?php
include '../layout/adminLayout.php';

$erContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex flex-wrap items-center text-gray-500 text-sm mb-2 gap-1">
    <i class="bx bx-calendar text-red-600 text-lg"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span>/</span>
    <span class="text-red-600 font-medium">Emergency Room Scheduling</span>
  </nav>

  <!-- Page Header -->
  <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3">
    <div class="flex items-center gap-2 flex-wrap">
      <i class="bx bx-first-aid text-red-600 text-3xl"></i>
      <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Emergency Room Scheduling</h1>
    </div>

    <div class="flex justify-start sm:justify-end">
      <button onclick="openERModal()" 
        class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white rounded-lg shadow flex items-center gap-2 whitespace-nowrap">
        <i class="bx bx-plus"></i> Add ER Schedule
      </button>
    </div>
  </div>

  <!-- Schedule Table -->
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4 text-slate-700">Current ER Schedules</h2>
    <p class="text-gray-600 mb-4">View and manage emergency room schedules for doctors and staff.</p>

    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg">
        <thead class="bg-gray-100">
          <tr>
            <th class="py-3 px-4 border-b text-left">Doctor</th>
            <th class="py-3 px-4 border-b text-left">Shift</th>
            <th class="py-3 px-4 border-b text-left">Date</th>
            <th class="py-3 px-4 border-b text-left">Actions</th>
          </tr>
        </thead>
        <tbody id="erTableBody">
          <tr><td colspan="4" class="py-3 text-center text-gray-500">Loading...</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal -->
<div id="erModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-lg">
    <h2 class="text-xl font-semibold mb-4">Add Emergency Room Schedule</h2>
    <form id="erScheduleForm">
      <div class="mb-4">
        <label class="block text-gray-700 mb-1">Doctor Name</label>
        <input id="doctor_name" type="text" class="w-full border px-3 py-2 rounded" required>
      </div>
      <div class="mb-4">
        <label class="block text-gray-700 mb-1">Shift</label>
        <input id="shift_time" type="text" class="w-full border px-3 py-2 rounded" placeholder="e.g. 08:00 AM - 04:00 PM" required>
      </div>
      <div class="mb-4">
        <label class="block text-gray-700 mb-1">Date</label>
        <input id="schedule_date" type="date" class="w-full border px-3 py-2 rounded" required>
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeERModal()" class="px-4 py-2 bg-gray-500 text-white rounded">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
const API_URL = "https://core2.hospitalmngt2.com/api/er_schedules.php";
let editId = null;

async function loadERSchedules() {
  const res = await fetch(API_URL);
  const data = await res.json();
  const tbody = document.getElementById("erTableBody");
  tbody.innerHTML = "";

  if (!data.length) {
    tbody.innerHTML = "<tr><td colspan=\'4\' class=\'text-center py-4 text-gray-500\'>No schedules found.</td></tr>";
    return;
  }

  data.forEach(s => {
    tbody.innerHTML += `
      <tr class="hover:bg-gray-50">
        <td class="py-3 px-4 border-b">${s.doctor_name}</td>
        <td class="py-3 px-4 border-b">${s.shift_time}</td>
        <td class="py-3 px-4 border-b">${s.schedule_date}</td>
        <td class="py-3 px-4 border-b">
          <button class="text-blue-600 hover:underline mr-2" onclick="editSchedule(${s.id}, \`${s.doctor_name}\`, \`${s.shift_time}\`, \`${s.schedule_date}\`)"><i class="bx bx-edit"></i> Edit</button>
          <button class="text-red-600 hover:underline" onclick="deleteSchedule(${s.id})"><i class="bx bx-trash"></i> Delete</button>
        </td>
      </tr>`;
  });
}

document.addEventListener("DOMContentLoaded", loadERSchedules);

function openERModal() {
  document.getElementById("erModal").classList.remove("hidden");
}
function closeERModal() {
  document.getElementById("erModal").classList.add("hidden");
  document.getElementById("erScheduleForm").reset();
  editId = null;
}

function editSchedule(id, doctor_name, shift_time, schedule_date) {
  editId = id;
  openERModal();
  document.getElementById("doctor_name").value = doctor_name;
  document.getElementById("shift_time").value = shift_time;
  document.getElementById("schedule_date").value = schedule_date;
}

document.getElementById("erScheduleForm").addEventListener("submit", async function(e) {
  e.preventDefault();

  const data = {
    doctor_name: document.getElementById("doctor_name").value,
    shift_time: document.getElementById("shift_time").value,
    schedule_date: document.getElementById("schedule_date").value
  };

  const method = editId ? "PUT" : "POST";
  if (editId) data.id = editId;

  await fetch(API_URL, {
    method,
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(data)
  });

  closeERModal();
  loadERSchedules();
});

async function deleteSchedule(id) {
  if (!confirm("Are you sure you want to delete this schedule?")) return;
  await fetch(`${API_URL}?id=${id}`, { method: "DELETE" });
  loadERSchedules();
}
</script>
';

adminLayout($erContent);
?>
