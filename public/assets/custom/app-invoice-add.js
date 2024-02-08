/**
 * App Invoice - Add
 */

"use strict";

function updateValues(
    totalCoursesPrice,
    totalCoursesFees,
    totalCoursesAdditionals,
    totalCoursesDiscount
) {
    // calculate custom items
    let customItems = document.querySelectorAll(".custom-invoice-item");
    let totalDiscountedCustomPrice = 0;

    customItems.forEach((item) => {
        const priceInput = item.querySelector(".custom-invoice-item-price");
        const feesInput = item.querySelector(".custom-invoice-item-fees");
        const additionalInput = item.querySelector(
            ".custom-invoice-item-additional"
        );
        const discountInput = item.querySelector(
            ".custom-invoice-item-discount"
        );

        const price = parseFloat(priceInput.value) || 0;
        const fees = parseFloat(feesInput.value) || 0;
        const additional = parseFloat(additionalInput.value) || 0;
        const discount = parseFloat(discountInput.value) || 0;

        // Calculate the total for each item
        const itemTotal =
            price * (1 + fees / 100) * (1 - discount / 100) + additional;

        // Add the individual item total to the corresponding total variables
        totalCustomPrice += price;
        totalCustomFees += fees;
        totalCustomAdd += additional;
        totalCustomDiscount += discount;

        // Add the discounted item total to the grand total
        totalDiscountedCustomPrice += itemTotal;
    });

    document.getElementById("custom-total-price").textContent =
        totalDiscountedCustomPrice.toFixed(2);

    // Calculate total price
    totalPrice =
        totalDiscountedCustomPrice +
        totalCoursesPrice *
            (1 + totalCoursesFees / 100) *
            (1 - totalCoursesDiscount / 100) +
        parseFloat(totalCoursesAdditionals);

    $(".total_totalPrice").html("");
    $(".total_totalPrice").html(totalPrice);

    var totalPriceElements = document.querySelectorAll(".total_totalPrice");

    totalPriceElements.forEach(function (element) {
        element.textContent = totalPrice.toFixed(2);
    });
}

function calculateTotal() {
    totalCoursesPrice = 0;
    totalCoursesFees = 0;
    totalCoursesDiscount = 0;
    totalCoursesAdd = 0;

    totalCustomPrice = 0;
    totalCustomFees = 0;
    totalCustomDiscount = 0;
    totalCustomAdd = 0;

    totalPrice = 0;

    $("#select2_course_select option:selected").each(function () {
        var dataValue = $(this).data("price");
        totalCoursesPrice += dataValue;
    });

    totalCoursesFees = document.getElementById(
        "course-invoice-item-fees"
    ).value; // courses fees
    totalCoursesDiscount = document.getElementById(
        "course-invoice-item-discount"
    ).value; // courses discount
    totalCoursesAdd = document.getElementById(
        "course-invoice-item-additional"
    ).value; // courses additional

    updateValues(
        totalCoursesPrice,
        totalCoursesFees,
        totalCoursesAdd,
        totalCoursesDiscount
    );
}

// Attach a "change" event listener to each input element
function attachChangeEventListeners() {
    const customPriceInputs = document.querySelectorAll(
        ".custom-invoice-item-price"
    );
    const customFeesInputs = document.querySelectorAll(
        ".custom-invoice-item-fees"
    );
    const customAddInputs = document.querySelectorAll(
        ".custom-invoice-item-additional"
    );
    const customDiscountInputs = document.querySelectorAll(
        ".custom-invoice-item-discount"
    );

    customPriceInputs.forEach((input) => {
        input.addEventListener("change", function () {
            calculateTotal();
            $(".course-invoice-item-price").val("");
            $(".course-invoice-item-price").val(totalCoursesPrice);
            $(".net-price").html("");
            $(".net-price").html(
                parseFloat(totalCustomPrice) + parseFloat(totalCoursesPrice)
            );
        });
    });
    customFeesInputs.forEach((input) => {
        input.addEventListener("change", function () {
            calculateTotal();
            $(".fees").html(
                "(" +
                    parseFloat(totalCoursesFees) +
                    "%)" +
                    "(" +
                    parseFloat(totalCustomFees) +
                    "%)"
            );
        });
    });
    customAddInputs.forEach((input) => {
        input.addEventListener("change", function () {
            calculateTotal();
            $(".adds").html(
                parseFloat(totalCustomAdd) + parseFloat(totalCoursesAdd)
            );
        });
    });
    customDiscountInputs.forEach((input) => {
        input.addEventListener("change", function () {
            calculateTotal();
            $(".discounts").html(
                "(" +
                    parseFloat(totalCoursesDiscount) +
                    "%)" +
                    "(" +
                    parseFloat(totalCustomDiscount) +
                    "%)"
            );
        });
    });
}

(function () {
    const invoiceItemPriceList = document.querySelectorAll(
            ".invoice-item-price"
        ),
        invoiceItemQtyList = document.querySelectorAll(".invoice-item-qty"),
        invoiceDateList = document.querySelectorAll(".date-picker");

    // Price
    if (invoiceItemPriceList) {
        invoiceItemPriceList.forEach(function (invoiceItemPrice) {
            new Cleave(invoiceItemPrice, {
                delimiter: "",
                numeral: true,
            });
        });
    }

    // Qty
    if (invoiceItemQtyList) {
        invoiceItemQtyList.forEach(function (invoiceItemQty) {
            new Cleave(invoiceItemQty, {
                delimiter: "",
                numeral: true,
            });
        });
    }

    // Datepicker
    if (invoiceDateList) {
        invoiceDateList.forEach(function (invoiceDateEl) {
            invoiceDateEl.flatpickr({
                monthSelectorType: "static",
            });
        });
    }
})();

// repeater (jquery)
$(function () {
    var applyChangesBtn = $(".btn-apply-changes"),
        discount,
        tax1,
        tax2,
        discountInput,
        tax1Input,
        tax2Input,
        sourceItem = $(".source-item"),
        adminDetails = {
            "App Design": "Designed UI kit & app pages.",
            "App Customization": "Customization & Bug Fixes.",
            "ABC Template": "Bootstrap 4 admin template.",
            "App Development": "Native App Development.",
        };

    // Prevent dropdown from closing on tax change
    $(document).on("click", ".tax-select", function (e) {
        e.stopPropagation();
    });

    // On tax change update it's value value
    function updateValue(listener, el) {
        listener.closest(".repeater-wrapper").find(el).text(listener.val());
    }

    // Apply item changes btn
    if (applyChangesBtn.length) {
        $(document).on("click", ".btn-apply-changes", function (e) {
            var $this = $(this);
            tax1Input = $this.closest(".dropdown-menu").find("#taxInput1");
            tax2Input = $this.closest(".dropdown-menu").find("#taxInput2");
            discountInput = $this
                .closest(".dropdown-menu")
                .find("#discountInput");
            tax1 = $this.closest(".repeater-wrapper").find(".tax-1");
            tax2 = $this.closest(".repeater-wrapper").find(".tax-2");
            discount = $(".discount");

            if (tax1Input.val() !== null) {
                updateValue(tax1Input, tax1);
            }

            if (tax2Input.val() !== null) {
                updateValue(tax2Input, tax2);
            }

            if (discountInput.val().length) {
                $this
                    .closest(".repeater-wrapper")
                    .find(discount)
                    .text(discountInput.val() + "%");
            }
        });
    }

    // Repeater init
    if (sourceItem.length) {
        sourceItem.on("submit", function (e) {
            e.preventDefault();
        });
        sourceItem.repeater({
            show: function () {
                $(this).slideDown();
                // Initialize tooltip on load of each item
                const tooltipTriggerList = [].slice.call(
                    document.querySelectorAll('[data-bs-toggle="tooltip"]')
                );
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
                // }
                // Initial attachment of event listeners
                attachChangeEventListeners();
            },
            hide: function (e) {
                $(this).remove();
                attachChangeEventListeners();
                calculateTotal();
            },
        });
    }

    // Item details select onchange
    $(document).on("change", ".item-details", function () {
        var $this = $(this),
            value = adminDetails[$this.val()];
        if ($this.next("textarea").length) {
            $this.next("textarea").val(value);
        } else {
            $this.after(
                '<textarea class="form-control" rows="2">' +
                    value +
                    "</textarea>"
            );
        }
    });
});
