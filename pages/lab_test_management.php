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
    <div class="flex items-center gap-2 flex-wrap">
      <i class="bx bx-test-tube text-slate-700 text-3xl"></i>
      <h1 class="text-xl sm:text-2xl font-bold text-gray-800 truncate">Lab Test Management</h1>
    </div>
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
        <!-- Dynamic rows -->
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
    <h2 class="text-xl font-semibold mb-4" id="modalTitle">Add Lab Test</h2>
    <form id="testForm" class="space-y-4">
      <input type="hidden" id="testId">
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


';

adminLayout($labTestContent);
?>
<script>
const apiUrl = "https://core2.hospitalmngt2.com/api/lab_tests.php";
const table = document.getElementById("testTable");
const form = document.getElementById("testForm");
const modalTitle = document.getElementById("modalTitle");
const testModal = document.getElementById("testModal");
let editId = null;

// ✅ Load All Tests
async function loadTests() {
  table.innerHTML = `
    <tr>
      <td colspan="5" class="text-center py-4 text-gray-500">
        Loading...
      </td>
    </tr>
  `;

  try {
    const res = await fetch(apiUrl);
    const data = await res.json();

    // Handle invalid response
    if (!Array.isArray(data)) {
      table.innerHTML = `
        <tr>
          <td colspan="5" class="text-center py-4 text-gray-500">
            No data found.
          </td>
        </tr>
      `;
      return;
    }

    // Handle empty list
    if (data.length === 0) {
      table.innerHTML = `
        <tr>
          <td colspan="5" class="text-center py-4 text-gray-500">
            No lab tests found.
          </td>
        </tr>
      `;
      return;
    }

    // ✅ Render rows
    table.innerHTML = "";
    data.forEach(test => {
      const row = document.createElement("tr");
      row.innerHTML = `
        <td class="px-4 py-2">${test.test_name}</td>
        <td class="px-4 py-2">${test.category}</td>
        <td class="px-4 py-2">₱ ${parseFloat(test.cost).toFixed(2)}</td>
        <td class="px-4 py-2">
          <span class="px-2 py-1 text-xs rounded ${
            test.status === "Active"
              ? "bg-green-100 text-green-700"
              : "bg-red-100 text-red-700"
          }">${test.status}</span>
        </td>
        <td class="px-4 py-2 text-center flex justify-center gap-2 flex-wrap">
          <button 
            class="p-2 bg-yellow-400 text-white rounded hover:bg-yellow-500"
            onclick="editTest(${test.id}, '${test.test_name}', '${test.category}', ${test.cost}, '${test.status}')">
            <i class="bx bx-edit text-xl"></i>
          </button>
          <button 
            class="p-2 bg-red-500 text-white rounded hover:bg-red-600"
            onclick="deleteTest(${test.id})">
            <i class="bx bx-trash text-xl"></i>
          </button>
        </td>
      `;
      table.appendChild(row);
    });

  } catch (error) {
    console.error("Error loading tests:", error);
    table.innerHTML = `
      <tr>
        <td colspan="5" class="text-center py-4 text-red-500">
          Error loading data. Please try again later.
        </td>
      </tr>
    `;
  }
}

// ✅ Open/Close Modal
function openTestModal() {
  form.reset();
  editId = null;
  modalTitle.textContent = "Add Lab Test";
  testModal.classList.remove("hidden");
}

function closeTestModal() {
  testModal.classList.add("hidden");
}

// ✅ Edit Test
function editTest(id, name, category, cost, status) {
  editId = id;
  modalTitle.textContent = "Edit Lab Test";
  document.getElementById("testName").value = name;
  document.getElementById("testCategory").value = category;
  document.getElementById("testCost").value = cost;
  document.getElementById("testStatus").value = status;
  testModal.classList.remove("hidden");
}

// ✅ Save (Add or Update)
form.addEventListener("submit", async (e) => {
  e.preventDefault();

  const payload = {
    test_name: document.getElementById("testName").value.trim(),
    category: document.getElementById("testCategory").value.trim(),
    cost: document.getElementById("testCost").value.trim(),
    status: document.getElementById("testStatus").value,
  };

  if (!payload.test_name || !payload.category || !payload.cost) {
    alert("Please fill out all required fields.");
    return;
  }

  const method = editId ? "PUT" : "POST";
  const url = editId ? `${apiUrl}?id=${editId}` : apiUrl;

  try {
    const res = await fetch(url, {
      method,
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload),
    });

    const result = await res.json();
    alert(result.message || "Saved successfully");
    closeTestModal();
    loadTests();

  } catch (error) {
    console.error("Save error:", error);
    alert("Error saving lab test. Please try again.");
  }
});

// ✅ Delete Test
async function deleteTest(id) {
  if (!confirm("Are you sure you want to delete this test?")) return;
  try {
    const res = await fetch(`${apiUrl}?id=${id}`, { method: "DELETE" });
    const result = await res.json();
    alert(result.message || "Deleted successfully");
    loadTests();
  } catch (error) {
    console.error("Delete error:", error);
    alert("Error deleting test. Please try again.");
  }
}

// Initial load
loadTests();
</script>

