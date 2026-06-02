const API = "http://localhost:8000/api/users";

// Listado de los usuarios
async function loadUsers() {

    const table = document.getElementById("usersTable");
    if (!table) return; 

    try {
        const res = await fetch(API);
        
        const users = await res.json();
        
        table.innerHTML = "";

        users.forEach(u => {
            table.innerHTML += `
                <tr>
                    <td><i class="fas fa-user-circle text-muted mr-2"></i>${u.nombres} ${u.apellidos}</td>
                    <td>${u.email}</td>
                    <td><i class="fas fa-mobile-alt text-muted mr-2"></i>${u.phone || 'N/A'}</td>
                    <td class="text-center">
                        <button class="btn btn-xs btn-info shadow-sm font-weight-bold mr-1" onclick="editUser('${u.uid}')" title="Editar Usuario">
                            <i class="fas fa-pencil-alt mr-1"></i> Editar
                        </button>
                        <button class="btn btn-xs btn-danger shadow-sm font-weight-bold" onclick="deleteUser('${u.uid}')" title="Eliminar Usuario">
                            <i class="fas fa-trash-alt mr-1"></i> Eliminar
                        </button>
                    </td>
                </tr>
            `;
        });
    } catch (error) {
        console.error("Error al cargar usuarios:", error);
    }
}

function openModalCreate() {
    document.getElementById("userForm").reset(); 
    document.getElementById("uid").value = "";   
    
    const titleEl = document.getElementById("modalTitle");
    if (titleEl) titleEl.innerHTML = "Nuevo Usuario";

    $('#userModal').modal('show'); 
}

async function editUser(uid) {
    const titleEl = document.getElementById("modalTitle");
    if (titleEl) titleEl.innerHTML = "Editar Usuario";

    try {

        const res = await fetch(API + "/" + uid);
        const u = await res.json();

        document.getElementById("uid").value = u.uid;
        document.getElementById("nombres").value = u.nombres;
        document.getElementById("apellidos").value = u.apellidos;
        document.getElementById("email").value = u.email;
        document.getElementById("phone").value = u.phone || "";

        $('#userModal').modal('show');
    } catch (error) {
        console.error("Error al cargar datos del usuario:", error);
        Swal.fire("Error", "No se pudieron recuperar los datos del usuario.", "error");
    }
}

async function saveUser(e) {
    
    if (e) e.preventDefault(); 

    const uid = document.getElementById("uid").value;

    const data = {
        nombres: document.getElementById("nombres").value.trim(),
        apellidos: document.getElementById("apellidos").value.trim(),
        email: document.getElementById("email").value.trim(),
        phone: document.getElementById("phone").value.trim()
    };

    if (!data.nombres || !data.apellidos || !data.email) {
        Swal.fire("Atención", "Por favor complete todos los campos requeridos.", "warning");
        return;
    }

    try {
        if (uid) {

            await fetch(API + "/" + uid, {
                method: "PUT",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(data)
            });

            $('#userModal').modal('hide');

            Swal.fire({
                title: "¡Usuario Actualizado!",
                text: "Los cambios se guardaron con éxito.",
                icon: "success",
                confirmButtonColor: "#007bff"
            }).then(() => {
                loadUsers(); 
            });

        } else {

            await fetch(API, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(data)
            });

            $('#userModal').modal('hide');

            Swal.fire({
                title: "¡Usuario Creado!",
                text: "El nuevo usuario fue registrado con éxito.",
                icon: "success",
                confirmButtonColor: "#007bff"
            }).then(() => {
                loadUsers(); 
            });
        }

    } catch (error) {
        console.error("Error al guardar el formulario:", error);
        Swal.fire("¡Error!", "Ocurrió un error al intentar guardar los datos.", "error");
    }
}

async function deleteUser(uid) {
    Swal.fire({
        title: "¿Eliminar usuario?",
        text: "Esta acción removerá el registro definitivamente de la base de datos local",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#dc3545",
        cancelButtonColor: "#0d6efd",
        confirmButtonText: "Sí, borrar",
        cancelButtonText: "Cancelar"
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                await fetch(API + "/" + uid, { method: "DELETE" });
                
                Swal.fire({
                    title: "¡Eliminado!",
                    text: "El usuario ha sido borrado con éxito.",
                    icon: "success",
                    confirmButtonColor: "#007bff"
                });

                loadUsers();

                loadUsers(); 
            } catch (error) {
                console.error("Error al eliminar:", error);
                Swal.fire("Error", "No se pudo eliminar al usuario", "error");
            }
        }
    });
}

document.addEventListener("DOMContentLoaded", () => {
    loadUsers();

    const form = document.getElementById("userForm");
    if (form) {
        form.addEventListener("submit", saveUser);
    }
});