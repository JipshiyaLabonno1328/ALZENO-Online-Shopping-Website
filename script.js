
$(document).ready(function () {

    // Show message when a product is added
    $(".action-btn").click(function () {
        console.log("ALZENO button clicked!");
    });

    // Confirm before removing an item
    $("a[href*='remove=']").click(function (event) {
        let confirmRemove = confirm("Do you want to remove this product?");

        if (!confirmRemove) {
            event.preventDefault();
        }
    });

    // Welcome message in browser console
    console.log("Welcome to ALZENO!");
});
