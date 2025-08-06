document.addEventListener('alpine:init', () => {

    //Delete Confirmation Alert
    window.addEventListener('showDeleteAlert', event => {
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Delete"
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('confirmedDeleted');
            }
        });
    });

    // Delete Confirmation Success Alert
    window.addEventListener('successfulDeleted', event => {
        const eventData = event.detail[0]; // Accessing the first element of the array
        if (eventData && eventData.title && eventData.type) {
            Swal.fire({
                icon: eventData.type,
                title: eventData.title,
                showConfirmButton: false,
                timer: 1500
            });
        } else {
            console.error('Invalid event data format:', eventData);
        }
    });

    //Status Change Confirmation Alert
    window.addEventListener('showStatusChangeAlert', event => {
        Swal.fire({
            title: "Are you sure?",
            text: "Status will be changed!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Change"
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('confirmedStatusChange');

            }
        });
    });

    window.addEventListener('successfulStatusChanged', event => {
        const eventData = event.detail[0]; // Accessing the first element of the array
        if (eventData && eventData.title && eventData.type) {
            Swal.fire({
                icon: eventData.type,
                title: eventData.title,
                showConfirmButton: false,
                timer: 1500
            });
        } else {
            console.error('Invalid event data format:', eventData);
        }
    });

    //Insert & Update Success Alert
    window.addEventListener('success', event => {
        const eventData = event.detail[0];
        if (eventData && eventData.title && eventData.type) {
            Swal.fire({
                icon: eventData.type,
                title: eventData.title,
                showConfirmButton: false,
                timer: 1500
            });
        } else {
            console.error('Invalid event data format:', eventData);
        }
    });
});
