
function editInDatabase(id, PathToProject, CurrentDirName) {
    // alert("Edit item with ID: " + id);
    window.location.href = PathToProject + "/modules/" + CurrentDirName + "/" + CurrentDirName + "Edit.php?ID=" + id;
}

function deleteInDatabase(id, PathToProject, CurrentDirName) {
    if (confirm("Are you sure you want to delete user ID: " + id + "?")) {
        // alert("Delete user: " + id);
        // TODO: Make AJAX call to delete user from DB

        window.location.href = PathToProject + "/modules/" + CurrentDirName + "/" + CurrentDirName + "View.php?Delete=1&ID=" + id;
    }

}

const sidebar = document.getElementById('sidebar');
const hamburger = document.getElementById('hamburger');
hamburger.addEventListener('click', () => {
    sidebar.classList.toggle('active');
});

const activePanel = document.getElementById('ActivePanel');
activePanel.addEventListener('click', () => {
    sidebar.classList.toggle('active');
});
const profileBtn = document.getElementById('profileBtn');
const profileMenu = document.getElementById('profileMenu');

// Toggle dropdown
profileBtn.addEventListener('click', () => {
    profileMenu.style.display = profileMenu.style.display === 'block' ? 'none' : 'block';
});

// Close dropdown if click outside
window.addEventListener('click', (e) => {
    if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
        profileMenu.style.display = 'none';
    }
});