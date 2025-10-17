<?php
include '../layout/adminLayout.php';

// Define the content using a PHP variable
$prescriptionManagementContent = '
<div class="p-6">

  <nav class="flex flex-wrap items-center text-gray-500 text-sm mb-4 gap-1">
  <i class="bx bx-notepad text-slate-600 text-lg"></i>
  <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="text-slate-700 font-medium truncate">Prescription Management</span>
</nav>

<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-notepad text-slate-700 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800 truncate">Prescription Management</h1>
  </div>

  <button onclick="openPrescriptionModal(null)" 
    class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap mt-2 sm:mt-0">
    <i class="bx bx-plus"></i> Add Prescription
  </button>
</div>

  <div id="prescriptionGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <p id="loadingMessage" class="col-span-full text-center text-gray-500">Loading prescriptions...</p>
  </div>
</div>

<div id="prescriptionModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
    <h2 id="modalTitle" class="text-xl font-bold mb-4">Add Prescription</h2>
    <form id="prescriptionForm">
      <input type="hidden" id="prescriptionId">

      <label for="patient_name" class="block mb-2 font-medium">Patient Name</label>
      <input type="text" id="patient_name" name="patient_name" class="w-full border p-2 mb-4 rounded focus:ring focus:ring-slate-200" placeholder="Enter patient name" required>

      <label for="doctor_name" class="block mb-2 font-medium">Doctor Name</label>
      <input type="text" id="doctor_name" name="doctor_name" class="w-full border p-2 mb-4 rounded focus:ring focus:ring-slate-200" placeholder="Enter doctor name" required>

      <label for="medications" class="block mb-2 font-medium">Medications</label>
      <textarea id="medications" name="medications" class="w-full border p-2 mb-4 rounded focus:ring focus:ring-slate-200" placeholder="Enter prescribed medications" rows="3" required></textarea>

      <label for="prescription_date" class="block mb-2 font-medium">Date</label>
      <input type="date" id="prescription_date" name="prescription_date" class="w-full border p-2 mb-4 rounded focus:ring focus:ring-slate-200" required>

      <div id="formMessage" class="text-sm text-red-600 mb-4 hidden"></div>

      <div class="flex justify-end gap-2">
        <button type="button" onclick="closePrescriptionModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
        <button type="submit" id="saveButton" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save Prescription</button>
      </div>
    </form>
  </div>
</div>

<div id="toast" class="fixed bottom-5 right-5 p-3 rounded-lg text-white shadow-lg transition-opacity duration-300 opacity-0 hidden"></div>


';

// Output the content by calling the adminLayout function (assumed to exist)
adminLayout($prescriptionManagementContent);
?>

<script>
  // API Endpoint URL
  // NOTE: Adjust the path based on your file structure (e.g., if this file is in /admin and API is in /api)
  const API_URL = "../api/prescriptions.php"; 
  const prescriptionGrid = document.getElementById("prescriptionGrid");
  const prescriptionModal = document.getElementById("prescriptionModal");
  const modalTitle = document.getElementById("modalTitle");
  const prescriptionForm = document.getElementById("prescriptionForm");
  const loadingMessage = document.getElementById("loadingMessage");
  const toast = document.getElementById("toast");

  // --- Utility Functions ---

  function showToast(message, type = "success") {
    toast.textContent = message;
    toast.className = "fixed top-5 right-5 p-3 rounded-lg text-white shadow-lg transition-opacity duration-300";
    if (type === "success") {
      toast.classList.add("bg-green-500");
    } else if (type === "error") {
      toast.classList.add("bg-red-500");
    } else {
      toast.classList.add("bg-blue-500");
    }
    toast.classList.remove("opacity-0", "hidden");
    setTimeout(() => {
      toast.classList.add("opacity-0");
      setTimeout(() => toast.classList.add("hidden"), 300);
    }, 3000);
  }

  // --- Modal Control Functions ---

  /**
   * Opens the modal and populates it for editing if a prescription object is passed.
   * @param {Object | null} prescriptionData The data for the prescription to edit, or null for a new one.
   */
  function openPrescriptionModal(prescriptionData) {
    prescriptionForm.reset(); // Clear form fields
    document.getElementById("prescriptionId").value = "";
    document.getElementById("formMessage").classList.add("hidden");

    if (prescriptionData) {
      // Edit mode
      modalTitle.textContent = "Edit Prescription #" + prescriptionData.id;
      document.getElementById("prescriptionId").value = prescriptionData.id;
      document.getElementById("patient_name").value = prescriptionData.patient_name;
      document.getElementById("doctor_name").value = prescriptionData.doctor_name;
      document.getElementById("medications").value = prescriptionData.medications;
      // The date field in the form expects 'YYYY-MM-DD'
      document.getElementById("prescription_date").value = prescriptionData.prescription_date; 
    } else {
      // Add mode
      modalTitle.textContent = "Add Prescription";
    }
    prescriptionModal.classList.remove("hidden");
  }

  function closePrescriptionModal() {
    prescriptionModal.classList.add("hidden");
  }

  // --- API / CRUD Functions (Data Management) ---

  /**
   * Renders the card HTML for a single prescription.
   * @param {Object} prescription
   * @returns {string} The HTML string for the card.
   */
  function createPrescriptionCard(prescription) {
    // FIX: Using double quotes (") for onclick attributes inside the template literal (backticks) 
    // to prevent the Uncaught SyntaxError.
    return `
      <div class="bg-white p-4 rounded-lg shadow-md border hover:shadow-lg transition" data-id="${prescription.id}">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">Prescription #P-${prescription.id}</h2>
        <p class="text-gray-600"><span class="font-semibold">Patient:</span> ${prescription.patient_name}</p>
        <p class="text-gray-600"><span class="font-semibold">Doctor:</span> ${prescription.doctor_name}</p>
        <p class="text-gray-600"><span class="font-semibold">Date:</span> ${prescription.prescription_date}</p>
        <p class="text-gray-600 mb-3"><span class="font-semibold">Medications:</span> ${prescription.medications}</p>
        <div class="flex gap-3">
          <button onclick="fetchSinglePrescription(${prescription.id})" class="text-blue-500 hover:text-blue-700 font-semibold">
            <i class="bx bx-edit"></i> Edit
          </button>
          <button onclick="deletePrescription(${prescription.id})" class="text-red-500 hover:text-red-700 font-semibold">
            <i class="bx bx-trash"></i> Delete
          </button>
        </div>
      </div>
    `;
  }

  /**
   * Fetches and displays all prescriptions. (READ - All)
   */
  async function fetchPrescriptions() {
    prescriptionGrid.innerHTML = "";
    loadingMessage.classList.remove("hidden");

    try {
      const response = await fetch(API_URL);
      if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
      
      const prescriptions = await response.json();
      loadingMessage.classList.add("hidden");

      if (prescriptions.length === 0) {
        prescriptionGrid.innerHTML = `<p class="col-span-full text-center text-gray-500">No prescriptions found.</p>`;
      } else {
        prescriptionGrid.innerHTML = prescriptions.map(createPrescriptionCard).join("");
      }
    } catch (error) {
      loadingMessage.classList.add("hidden");
      prescriptionGrid.innerHTML = `<p class="col-span-full text-center text-red-500">Error loading data: ${error.message}</p>`;
      showToast("Failed to load prescriptions.", "error");
      console.error("Fetch prescriptions error:", error);
    }
  }

  /**
   * Fetches a single prescription by ID for editing. (READ - Single)
   * @param {number} id
   */
  async function fetchSinglePrescription(id) {
    try {
      const response = await fetch(`${API_URL}?id=${id}`);
      const data = await response.json();

      if (response.ok && data.length > 0 && data[0].id) {
        // Your GET endpoint returns an array, so take the first element
        openPrescriptionModal(data[0]); 
      } else {
        showToast("Prescription not found.", "error");
      }
    } catch (error) {
      showToast("Failed to fetch prescription details.", "error");
      console.error("Fetch single error:", error);
    }
  }

  /**
   * Handles form submission for both CREATE and UPDATE.
   * @param {Event} e
   */
  prescriptionForm.addEventListener("submit", async function(e) {
    e.preventDefault();
    document.getElementById("formMessage").classList.add("hidden");
    
    const id = document.getElementById("prescriptionId").value;
    const method = id ? "PUT" : "POST";
    const actionText = id ? "updated" : "added";
    const data = {
      patient_name: document.getElementById("patient_name").value,
      doctor_name: document.getElementById("doctor_name").value,
      medications: document.getElementById("medications").value,
      prescription_date: document.getElementById("prescription_date").value
    };

    if (id) {
      data.id = id; // Include ID for PUT request
    }

    try {
      const response = await fetch(API_URL, {
        method: method,
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify(data),
      });

      const result = await response.json();

      if (response.ok) { // Check HTTP status code for success (200, 201)
        showToast(result.message || `Prescription successfully ${actionText}!`, "success");
        closePrescriptionModal();
        fetchPrescriptions(); // Refresh the list
      } else {
        document.getElementById("formMessage").textContent = `Error: ${result.message || "An unknown error occurred."}`;
        document.getElementById("formMessage").classList.remove("hidden");
        showToast(`Failed to ${id ? "update" : "add"} prescription.`, "error");
      }
    } catch (error) {
      document.getElementById("formMessage").textContent = `A network error occurred: ${error.message}`;
      document.getElementById("formMessage").classList.remove("hidden");
      showToast(`Network error.`, "error");
      console.error("Form submission error:", error);
    }
  });

  /**
   * Deletes a prescription after confirmation. (DELETE)
   * @param {number} id
   */
  async function deletePrescription(id) {
    if (!confirm(`Are you sure you want to delete Prescription #P-${id}? This action cannot be undone.`)) {
      return;
    }

    try {
      const response = await fetch(API_URL, {
        method: "DELETE",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ id: id }),
      });

      const result = await response.json();

      if (response.ok) { // Check HTTP status code for success (200)
        showToast(result.message || "Prescription deleted successfully!", "success");
        fetchPrescriptions(); // Refresh the list
      } else {
        showToast(`Failed to delete prescription: ${result.message || "Unknown error"}`, "error");
      }
    } catch (error) {
      showToast("Network error during deletion.", "error");
      console.error("Delete error:", error);
    }
  }

  // --- Initialization ---
  
  // Load prescriptions when the page is ready. This is safe because all functions
  // (openPrescriptionModal, fetchSinglePrescription, deletePrescription) are defined
  // before the DOMContentLoaded event fires.
  document.addEventListener("DOMContentLoaded", fetchPrescriptions);
</script>