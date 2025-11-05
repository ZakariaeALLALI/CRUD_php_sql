$(document).ready(function() {

    const apiBase = "backend/api/";

    // --- Load users ---
    function loadUsers() {
        $.ajax({
            url: apiBase + "GetUsers.php",
            type: "GET",
            dataType: "json",
            success: function(data) {
                let rows = "";
                data.forEach(u => {
                    rows += `<tr>
                        <td>${u.id}</td>
                        <td>${u.username}</td>
                        <td>${u.email}</td>
                        <td>${u.solde}</td>
                        <td>
                            <button class="action-btn update" data-id="${u.id}">Update</button>
                            <button class="action-btn delete" data-id="${u.id}">Delete</button>
                        </td>
                    </tr>`;
                });
                $("#users-body").html(rows);
            },
            error: function() {
                alert("Erreur lors du chargement des utilisateurs");
            }
        });
    }

    loadUsers(); // initial load

    // --- Add User ---
    $("#addUserForm").submit(function(e) {
        e.preventDefault();
        const newUser = {
            username: $("#username").val(),
            email: $("#email").val(),
            solde: parseInt($("#solde").val()) || 0
        };
        $.ajax({
            url: apiBase + "AddUser.php",
            type: "POST",
            contentType: "application/json",
            data: JSON.stringify(newUser),
            success: function(response) {
                alert(response.message);
                if (response.success) {
                    $("#addUserForm")[0].reset();
                    loadUsers();
                }
            },
            error: function() {
                alert("Erreur lors de l'ajout de l'utilisateur");
            }
        });
    });

    // --- Event delegation for Update/Delete ---
    $("#users-body").on("click", ".delete", function() {
        const id = $(this).data("id");
        if (!confirm("Are you sure you want to delete this user?")) return;
        $.ajax({
            url: apiBase + "RemoveUser.php",
            type: "POST",
            contentType: "application/json",
            data: JSON.stringify({id}),
            success: function(response) {
                alert(response.message);
                if (response.success) loadUsers();
            }
        });
    });

    $("#users-body").on("click", ".update", function() {
        const id = $(this).data("id");
        const username = prompt("Enter new username:");
        const email = prompt("Enter new email:");
        const solde = parseInt(prompt("Enter new solde:")) || 0;

        if (!username || !email) {
            alert("Username and email are required!");
            return;
        }

        $.ajax({
            url: apiBase + "UpdateUser.php",
            type: "POST",
            contentType: "application/json",
            data: JSON.stringify({id, username, email, solde}),
            success: function(response) {
                alert(response.message);
                if (response.success) loadUsers();
            }
        });
    });

});
