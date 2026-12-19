const API_URL = "api/complaints.php";
let allComplaints = [];

// Load complaints when page opens
document.addEventListener("DOMContentLoaded", fetchComplaints);
document.getElementById("filterStatus").addEventListener("change", renderComplaints);

// GET: Fetch all complaints from PHP REST API
async function fetchComplaints() {
    try {
        const res = await fetch(API_URL);
        allComplaints = await res.json();
        renderComplaints();
    } catch (err) {
        console.error("Error fetching complaints:", err);
    }
}

// Render complaints to the DOM
function renderComplaints() {
    const list = document.getElementById("complaintList");
    const filter = document.getElementById("filterStatus").value;
    list.innerHTML = "";

    const filtered = filter === "All"
        ? allComplaints
        : allComplaints.filter(c => c.status === filter);

    if (filtered.length === 0) {
        list.innerHTML = "<p class='meta'>No complaints found.</p>";
        return;
    }

    filtered.forEach(item => {
        const statusClass = item.status.replace(/\s+/g, "-");
        const div = document.createElement("div");
        div.className = `complaint-item status-${statusClass}`;
        div.innerHTML = `
            <div class="complaint-header">
                <strong>${escapeHTML(item.title)}</strong>
                <span class="badge">${escapeHTML(item.category)}</span>
            </div>
            <p class="meta">By ${escapeHTML(item.student_name)} &bull; ${item.created_at}</p>
            <p>${escapeHTML(item.description)}</p>
            <div class="actions">
                <select onchange="updateStatus(${item.id}, this.value)">
                    <option value="Pending" ${item.status === "Pending" ? "selected" : ""}>Pending</option>
                    <option value="In Progress" ${item.status === "In Progress" ? "selected" : ""}>In Progress</option>
                    <option value="Resolved" ${item.status === "Resolved" ? "selected" : ""}>Resolved</option>
                </select>
                <button class="btn-delete" onclick="deleteComplaint(${item.id})">Delete</button>
            </div>
        `;
        list.appendChild(div);
    });
}

// POST: Submit a new complaint
document.getElementById("complaintForm").addEventListener("submit", async (e) => {
    e.preventDefault();

    const payload = {
        student_name: document.getElementById("studentName").value.trim(),
        category: document.getElementById("category").value,
        title: document.getElementById("title").value.trim(),
        description: document.getElementById("description").value.trim()
    };

    try {
        const res = await fetch(API_URL, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        if (res.ok) {
            e.target.reset();
            fetchComplaints();
        }
    } catch (err) {
        console.error("Error submitting complaint:", err);
    }
});

// PUT: Update complaint status
async function updateStatus(id, status) {
    try {
        await fetch(API_URL, {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id, status })
        });
        fetchComplaints();
    } catch (err) {
        console.error("Error updating status:", err);
    }
}

// DELETE: Delete a complaint
async function deleteComplaint(id) {
    if (!confirm("Delete this complaint?")) return;
    try {
        await fetch(`${API_URL}?id=${id}`, { method: "DELETE" });
        fetchComplaints();
    } catch (err) {
        console.error("Error deleting complaint:", err);
    }
}

// Basic XSS protection when rendering user text
function escapeHTML(str) {
    return str.replace(/[&<>"']/g, m => ({
        "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
    }[m]));
}