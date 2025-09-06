<?php
include '../layout/adminLayout.php';

$medicineDispensingContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
<nav class="flex flex-wrap items-center text-gray-500 text-sm mb-4 gap-1">
  <i class="bx bx-capsule text-slate-600 text-lg"></i>
  <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="text-slate-700 font-medium truncate">Medicine Dispensing</span>
</nav>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
  <!-- Title + Icon -->
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-capsule text-slate-700 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800 truncate">Medicine Dispensing</h1>
  </div>

  <!-- Dispense Button -->
  <button onclick="openDispenseModal()" 
    class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap mt-2 sm:mt-0">
    <i class="bx bx-plus"></i> Dispense Medicine
  </button>
</div>


  <!-- Dispensed Medicines Table -->
  <div class="bg-white shadow-md rounded-lg p-6 overflow-x-auto">
    <table class="min-w-full table-auto">
      <thead class="bg-gray-100 text-gray-700">
        <tr>
          <th class="px-4 py-2 text-left">Patient</th>
          <th class="px-4 py-2 text-left">Medicine</th>
          <th class="px-4 py-2 text-left">Quantity</th>
          <th class="px-4 py-2 text-left">Prescribed By</th>
          <th class="px-4 py-2 text-left">Date Dispensed</th>
          <th class="px-4 py-2 text-left">Status</th>
          <th class="px-4 py-2 text-left">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr class="border-t hover:bg-gray-50">
          <td class="px-4 py-2">John Doe</td>
          <td class="px-4 py-2">Paracetamol 500mg</td>
          <td class="px-4 py-2">2</td>
          <td class="px-4 py-2">Dr. Smith</td>
          <td class="px-4 py-2">2025-08-24</td>
          <td class="px-4 py-2">
            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Dispensed</span>
          </td>
          <td class="px-4 py-2 flex gap-2">
            <button class="text-blue-500 hover:text-blue-700 font-semibold">
              <i class="bx bx-edit"></i> Edit
            </button>
            <button class="text-red-500 hover:text-red-700 font-semibold">
              <i class="bx bx-trash"></i> Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal for Dispensing Medicine -->
<div id="dispenseModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
    <h2 class="text-xl font-bold mb-4">Dispense Medicine</h2>
    <form>
      <label class="block mb-2">Patient Name</label>
      <input type="text" class="w-full border p-2 mb-4 rounded" placeholder="Enter patient name" required>

      <label class="block mb-2">Medicine</label>
      <input type="text" class="w-full border p-2 mb-4 rounded" placeholder="Enter medicine name" required>

      <label class="block mb-2">Quantity</label>
      <input type="number" class="w-full border p-2 mb-4 rounded" placeholder="Enter quantity" required>

      <label class="block mb-2">Prescribed By</label>
      <input type="text" class="w-full border p-2 mb-4 rounded" placeholder="Enter doctor name" required>

      <label class="block mb-2">Status</label>
      <select class="w-full border p-2 mb-4 rounded">
        <option value="Dispensed">Dispensed</option>
        <option value="Pending">Pending</option>
      </select>

      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeDispenseModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openDispenseModal() {
    document.getElementById("dispenseModal").classList.remove("hidden");
  }
  function closeDispenseModal() {
    document.getElementById("dispenseModal").classList.add("hidden");
  }
</script>
';

adminLayout($medicineDispensingContent);
?>
