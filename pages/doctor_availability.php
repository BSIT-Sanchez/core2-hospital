<?php
include '../layout/adminLayout.php';

$doctorAvailabilityContent = '
<div class="p-6">

<!-- Breadcrumb Navigation -->
<nav class="flex flex-wrap items-center text-gray-500 text-sm mb-2 gap-1">
  <i class="bx bx-home text-slate-600 text-lg"></i>
  <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="text-slate-700 font-medium">Doctor Availability</span>
</nav>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3">
  <!-- Title -->
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-user-check text-slate-700 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Doctor Availability</h1>
  </div>

  <!-- Button -->
  <div class="flex justify-start sm:justify-end">
    <button onclick="openAvailabilityModal()" 
      class="px-4 py-2 bg-slate-800 text-white rounded-lg shadow hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap">
      <i class="bx bx-plus"></i> Add Availability
    </button>
  </div>
</div>

<!-- Availability Table -->
<div class="bg-white shadow rounded-lg p-6">
  <h2 class="text-xl font-semibold mb-4 text-slate-700">Scheduled Availability</h2>
  <div class="overflow-x-auto">
    <table class="min-w-full border border-gray-200 rounded-lg">
      <thead class="bg-gray-100">
        <tr>
          <th class="py-3 px-4 border-b text-left">Doctor</th>
          <th class="py-3 px-4 border-b text-left">Specialty</th>
          <th class="py-3 px-4 border-b text-left">Date</th>
          <th class="py-3 px-4 border-b text-left">Time Slots</th>
          <th class="py-3 px-4 border-b text-left">Actions</th>
        </tr>
      </thead>
      <tbody id="availabilityTableBody"></tbody>
    </table>
  </div>
</div>
</div>

<!-- Modal -->
<div id="availabilityModal" class="fixed inset-0 hidden bg-gray-900 bg-opacity-50 flex justify-center items-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
    <h2 id="modalTitle" class="text-xl font-bold mb-4">Add Doctor Availability</h2>
    <form id="availabilityForm">
      <label class="block mb-2">Doctor Name</label>
      <input type="text" name="doctor_name" class="w-full p-2 border rounded mb-4" placeholder="Enter doctor name" required>

      <label class="block mb-2">Specialty</label>
      <input type="text" name="specialty" class="w-full p-2 border rounded mb-4" placeholder="Enter specialty" required>

      <label class="block mb-2">Date</label>
      <input type="date" name="availability_date" class="w-full p-2 border rounded mb-4" required>

      <label class="block mb-2">Time Slots</label>
      <input type="text" name="time_slots" class="w-full p-2 border rounded mb-4" placeholder="e.g. 09:00 AM - 12:00 PM" required>

      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeAvailabilityModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>


';

adminLayout($doctorAvailabilityContent);
?>
<script>
const API_URL = "https://core2.hospitalmngt2.com/api/doctor_availability.php";
let editId = null;

// Open/close modal
function openAvailabilityModal() {
  document.getElementById("availabilityModal").classList.remove("hidden");
  document.getElementById("modalTitle").innerText = editId ? "Edit Doctor Availability" : "Add Doctor Availability";
}
function closeAvailabilityModal() {
  document.getElementById("availabilityModal").classList.add("hidden");
  document.getElementById("availabilityForm").reset();
  editId = null;
}

// Load availability data
async function loadAvailability() {
  try {
    const response = await fetch(API_URL);
    const data = await response.json();

    const tbody = document.getElementById("availabilityTableBody");
    tbody.innerHTML = "";

    if (data.length === 0) {
      tbody.innerHTML = "<tr><td colspan=\'5\' class=\'text-center py-4 text-gray-500\'>No records found.</td></tr>";
      return;
    }

    data.forEach(item => {
      tbody.innerHTML += `
        <tr class="hover:bg-gray-50">
          <td class="py-3 px-4 border-b">${item.doctor_name}</td>
          <td class="py-3 px-4 border-b">${item.specialty}</td>
          <td class="py-3 px-4 border-b">${item.availability_date}</td>
          <td class="py-3 px-4 border-b">${item.time_slots}</td>
          <td class="py-3 px-4 border-b">
            <button onclick="editAvailability(${item.id}, '${item.doctor_name}', '${item.specialty}', '${item.availability_date}', '${item.time_slots}')"
              class="text-blue-600 hover:underline mr-2"><i class="bx bx-edit"></i> Edit</button>
            <button onclick="deleteAvailability(${item.id})" class="text-red-600 hover:underline"><i class="bx bx-trash"></i> Remove</button>
          </td>
        </tr>`;
    });
  } catch (error) {
    console.error("Error loading data:", error);
  }
}

// Edit record
function editAvailability(id, doctor, specialty, date, slots) {
  editId = id;
  const form = document.getElementById("availabilityForm");
  form.doctor_name.value = doctor;
  form.specialty.value = specialty;
  form.availability_date.value = date;
  form.time_slots.value = slots;
  openAvailabilityModal();
}

// Handle add/update submit
document.getElementById("availabilityForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  const formData = new FormData(e.target);
  const data = Object.fromEntries(formData.entries());

  try {
    let response;
    if (editId) {
      // Update record (PUT)
      data.id = editId;
      response = await fetch(API_URL, {
        method: "PUT",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify(data)
      });
    } else {
      // Add record (POST)
      response = await fetch(API_URL, {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify(data)
      });
    }

    const result = await response.json();
    if (result.status === "success") {
      alert(editId ? "✏️ Updated successfully!" : "✅ Added successfully!");
      closeAvailabilityModal();
      loadAvailability();
    } else {
      alert("❌ " + result.message);
    }
  } catch (error) {
    alert("⚠️ Failed to connect to server.");
  }
});

// Delete record
async function deleteAvailability(id) {
  if (!confirm("Are you sure you want to delete this availability?")) return;

  try {
    const response = await fetch(API_URL + "?id=" + id, { method: "DELETE" });
    const result = await response.json();

    if (result.status === "success") {
      alert("🗑️ Record deleted successfully!");
      loadAvailability();
    } else {
      alert("❌ " + result.message);
    }
  } catch (error) {
    alert("⚠️ Failed to delete record.");
  }
}

// Load data on page load
document.addEventListener("DOMContentLoaded", loadAvailability);
</script>