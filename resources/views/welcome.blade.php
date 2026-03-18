<!DOCTYPE html>
<html>

<head>
    <title>Livewire Todo</title>
    @livewireStyles
</head>

<body style="background: #f3f4f6; padding-top: 50px;">

    <livewire:todo-list />

    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('toast', (event) => {
                const data = event[0];

                // Tentukan warna berdasarkan tipe
                let bgColor = '#2ecc71'; // Default Hijau (Success)
                if (data.type === 'error') bgColor = '#e74c3c'; // Merah (Delete)
                if (data.type === 'info') bgColor = '#3498db'; // Biru (Edit/Update)

                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top', // Posisi tengah atas
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    background: bgColor, // Warna BG Dinamis
                    color: '#ffffff', // Tulisan Putih
                    iconColor: '#ffffff', // Icon Putih
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                });

                Toast.fire({
                    icon: data.type,
                    title: data.message
                });
            });
        });
    </script>
</body>

</html>