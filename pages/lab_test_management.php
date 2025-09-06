<?php
include '../layout/adminLayout.php';

$labTestContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex flex-wrap items-center text-gray-500 text-sm mb-4 gap-1">
    <i class="bx bx-home text-slate-600 text-lg"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span>/</span>
    <span class="text-slate-700 font-medium truncate">Lab Test Management</span>
  </nav>

  <!-- Page Header -->
  <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
    <!-- Title + Icon -->
    <div class="flex items-center gap-2 flex-wrap">
      <i class="bx bx-test-tube text-slate-700 text-3xl"></i>
      <h1 class="text-xl sm:text-2xl font-bold text-gray-800 truncate">Lab Test Management</h1>
    </div>
    <!-- Add Button -->
    <button onclick="openTestModal()" 
      class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap mt-2 sm:mt-0">
      <i class="bx bx-plus"></i> Add New Test
    </button>
  </div>

  <!-- Table -->
  <div class="bg-white shadow-md rounded-lg overflow-x-auto">
    <table class="min-w-full border border-gray-200">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-4 py-2 text-left text-gray-700 font-semibold">Test Name</th>
          <th class="px-4 py-2 text-left text-gray-700 font-semibold">Category</th>
          <th class="px-4 py-2 text-left text-gray-700 font-semibold">Cost</th>
          <th class="px-4 py-2 text-left text-gray-700 font-semibold">Status</th>
          <th class="px-4 py-2 text-center text-gray-700 font-semibold">Actions</th>
        </tr>
      </thead>
      <tbody id="testTable" class="divide-y divide-gray-200">
        <tr>
          <td class="px-4 py-2">Complete Blood Count</td>
          <td class="px-4 py-2">Hematology</td>
          <td class="px-4 py-2">₱ 500</td>
          <td class="px-4 py-2">
            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">Active</span>
          </td>
          <td class="px-4 py-2 text-center flex justify-center gap-2 flex-wrap">
            <button class="p-2 bg-yellow-400 text-white rounded hover:bg-yellow-500" onclick="editTest(this)">
              <i class="bx bx-edit text-xl"></i>
            </button>
            <button class="p-2 bg-red-500 text-white rounded hover:bg-red-600" onclick="deleteTest(this)">
              <i class="bx bx-trash text-xl"></i>
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div id="testModal" class="fixed inset-0 hidden bg-gray-900 bg-opacity-50 flex justify-center items-center z-50 p-4">
  <div class="bg-white w-full max-w-md rounded-lg shadow-lg p-6 relative">
    <button onclick="closeTestModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
      <i class="bx bx-x text-2xl"></i>
    </button>
    <h2 class="text-xl font-semibold mb-4">Add/Edit Lab Test</h2>
    <form id="testForm" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Test Name</label>
        <input type="text" id="testName" name="test_name" class="w-full border rounded-lg p-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Category</label>
        <input type="text" id="testCategory" name="category" class="w-full border rounded-lg p-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Cost (₱)</label>
        <input type="number" id="testCost" name="cost" class="w-full border rounded-lg p-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <select id="testStatus" name="status" class="w-full border rounded-lg p-2">
          <option value="Active">Active</option>
          <option value="Inactive">Inactive</option>
        </select>
      </div>
      <div class="flex justify-end gap-3 mt-4 flex-wrap">
        <button type="button" onclick="closeTestModal()" class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
function openTestModal() {
  document.getElementById("testModal").classList.remove("hidden");
}
function closeTestModal() {
  document.getElementById("testModal").classList.add("hidden");
}
function editTest(button) {
  openTestModal();
}
function deleteTest(button) {
  if(confirm("Are you sure you want to delete this test?")) {
    button.closest("tr").remove();
  }
}
</script>
';

adminLayout($labTestContent);
?>
