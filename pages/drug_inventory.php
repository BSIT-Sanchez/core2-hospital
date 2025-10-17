<?php
// drug_inventory.php
include '../layout/adminLayout.php';

$drugInventoryContent = '
<div class="p-6">

    <nav class="flex flex-wrap items-center text-gray-500 text-sm mb-4 gap-1">
        <i class="bx bx-capsule text-slate-600 text-lg"></i>
        <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
        <span>/</span>
        <span class="text-slate-700 font-medium truncate">Drug Inventory Management</span>
    </nav>

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
        <div class="flex items-center gap-2 flex-wrap">
            <i class="bx bx-capsule text-slate-700 text-3xl"></i>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800 truncate">Drug Inventory Management</h1>
        </div>

        <button onclick="openDrugModal()" id="addDrugButton"
            class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap mt-2 sm:mt-0">
            <i class="bx bx-plus"></i> Add Drug
        </button>
    </div>

    <div id="loadingIndicator" class="text-center p-8 text-gray-500">
        <i class="bx bx-loader-alt bx-spin text-4xl"></i>
        <p>Loading drugs...</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="drugCardGrid">
        </div>
</div>

<div id="drugModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
        <h2 class="text-xl font-bold mb-4" id="modalTitle">Add Drug</h2>
        <form id="drugForm">
            <input type="hidden" id="drugId">

            <label class="block mb-2">Drug Name</label>
            <input type="text" id="drugName" name="name" class="w-full border p-2 mb-4 rounded" placeholder="Enter drug name" required>

            <label class="block mb-2">Category</label>
            <input type="text" id="drugCategory" name="category" class="w-full border p-2 mb-4 rounded" placeholder="Enter category" required>

            <label class="block mb-2">Stock Quantity</label>
            <input type="number" id="drugStock" name="stock" class="w-full border p-2 mb-4 rounded" placeholder="Enter stock" required min="0">

            <label class="block mb-2">Expiry Date</label>
            <input type="date" id="drugExpiryDate" name="expiry_date" class="w-full border p-2 mb-4 rounded" required>

            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="closeDrugModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save</button>
            </div>
        </form>
    </div>
</div>
';

adminLayout($drugInventoryContent);
?>

<script>
    // Define the API endpoint URL here
    const API_ENDPOINT = "https://core2.hospitalmngt2.com/api/drugs.php"; 

    const drugCardGrid = document.getElementById("drugCardGrid");
    const loadingIndicator = document.getElementById("loadingIndicator");
    const drugModal = document.getElementById("drugModal");
    const drugForm = document.getElementById("drugForm");
    const modalTitle = document.getElementById("modalTitle");

    // --- Modal Functions (No Change) ---
    function openDrugModal(drug = null) {
        drugForm.reset(); 
        document.getElementById("drugId").value = "";

        if (drug) {
            // Edit mode
            modalTitle.textContent = "Edit Drug";
            document.getElementById("drugId").value = drug.id;
            document.getElementById("drugName").value = drug.name;
            document.getElementById("drugCategory").value = drug.category;
            document.getElementById("drugStock").value = drug.stock;
            document.getElementById("drugExpiryDate").value = drug.expiry_date;
        } else {
            // Add mode
            modalTitle.textContent = "Add Drug";
        }
        drugModal.classList.remove("hidden");
    }

    function closeDrugModal() {
        drugModal.classList.add("hidden");
    }

    // --- API and Rendering Functions ---

    /**
     * Renders a single drug card HTML.
     * @param {Object} drug 
     */
    function renderDrugCard(drug) {
        // Simple expiry check to highlight low/expired stock
        const isExpired = new Date(drug.expiry_date) < new Date();
        const expiryTextClass = isExpired ? "text-red-500 font-semibold" : "text-gray-600";
        const stockTextClass = drug.stock <= 50 ? "text-orange-500 font-semibold" : "text-gray-600";
        
        return `
            <div class="bg-white p-4 rounded-lg shadow-md border hover:shadow-lg transition">
                <h2 class="text-xl font-semibold text-gray-800 mb-2">${drug.name}</h2>
                <p class="text-gray-600"><span class="font-semibold">Category:</span> ${drug.category}</p>
                <p class="${stockTextClass}"><span class="font-semibold">Stock:</span> ${drug.stock}</p>
                <p class="${expiryTextClass} mb-3"><span class="font-semibold">Expiry:</span> ${drug.expiry_date}</p>
                <div class="flex gap-3">
                    <button onclick="editDrug(${drug.id})" class="text-blue-500 hover:text-blue-700 font-semibold">
                        <i class="bx bx-edit"></i> Edit
                    </button>
                    <button onclick="deleteDrug(${drug.id}, '${drug.name}')" class="text-red-500 hover:text-red-700 font-semibold">
                        <i class="bx bx-trash"></i> Delete
                    </button>
                </div>
            </div>
        `;
    }

    /**
     * Fetches all drugs from the API and renders the grid.
     */
    async function fetchAndRenderDrugs() {
        loadingIndicator.classList.remove("hidden");
        drugCardGrid.innerHTML = ""; 

        try {
            // USE THE VARIABLE HERE
            const response = await fetch(API_ENDPOINT, { 
                method: "GET",
                headers: { "Content-Type": "application/json" }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const drugs = await response.json();
            
            if (drugs.length === 0) {
                drugCardGrid.innerHTML = `<p class="col-span-3 text-center text-gray-500 p-4">No drugs found. Click "Add Drug" to get started! 💊</p>`;
            } else {
                drugs.forEach(drug => {
                    drugCardGrid.insertAdjacentHTML("beforeend", renderDrugCard(drug));
                });
            }

        } catch (error) {
            console.error("Error fetching drugs:", error);
            drugCardGrid.innerHTML = `<p class="col-span-3 text-center text-red-500 p-4">Failed to load inventory. Check the console for details.</p>`;
        } finally {
            loadingIndicator.classList.add("hidden");
        }
    }

    /**
     * Handles form submission for adding or editing a drug.
     */
    drugForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        
        const id = document.getElementById("drugId").value;
        const method = id ? "PUT" : "POST";

        const formData = {
            id: id ? parseInt(id) : undefined,
            name: document.getElementById("drugName").value,
            category: document.getElementById("drugCategory").value,
            stock: parseInt(document.getElementById("drugStock").value),
            expiry_date: document.getElementById("drugExpiryDate").value
        };

        try {
            // USE THE VARIABLE HERE
            const response = await fetch(API_ENDPOINT, {
                method: method,
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(formData) 
            });

            const result = await response.json();

            if (result.status === "success") {
                alert(`Drug ${id ? "updated" : "added"} successfully!`);
                closeDrugModal();
                fetchAndRenderDrugs(); 
            } else {
                alert(`Error: ${result.message || "Operation failed"}`);
            }

        } catch (error) {
            console.error("Form submission error:", error);
            alert("An error occurred during save.");
        }
    });

    /**
     * Opens the modal pre-filled with drug data for editing.
     * @param {number} id 
     */
    async function editDrug(id) {
        try {
            // USE THE VARIABLE HERE
            const response = await fetch(`${API_ENDPOINT}?id=${id}`);
            const drugs = await response.json(); 
            const drug = drugs[0]; 

            if (drug) {
                openDrugModal(drug);
            } else {
                alert("Drug not found.");
            }
        } catch (error) {
            console.error("Error fetching drug for edit:", error);
            alert("Could not load drug data for editing.");
        }
    }

    /**
     * Deletes a drug after confirmation.
     * @param {number} id 
     * @param {string} name 
     */
    async function deleteDrug(id, name) {
        if (confirm(`Are you sure you want to delete the drug: ${name}?`)) {
            try {
                // USE THE VARIABLE HERE
                const response = await fetch(`${API_ENDPOINT}?id=${id}`, {
                    method: "DELETE", 
                });
                
                const result = await response.json();

                if (result.status === "success") {
                    alert(`Drug "${name}" deleted successfully.`);
                    fetchAndRenderDrugs(); 
                } else {
                    alert(`Error deleting drug: ${result.message || "Operation failed"}`);
                }

            } catch (error) {
                console.error("Deletion error:", error);
                alert("An error occurred during deletion.");
            }
        }
    }

    // Initial load of drugs when the page is ready
    document.addEventListener("DOMContentLoaded", fetchAndRenderDrugs);

</script>