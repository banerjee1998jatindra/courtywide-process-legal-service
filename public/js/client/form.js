$(document).ready(function () {
    $(".jur_select").select2();
    $(".dynamic_se").select2();
    $(".select-search").select2();


    $('.nav-item').hover(
        function () {
            // On hover
            if (!$(this).hasClass('active')) {
                $(this).find('.nav-icon').each(function () {
                    var src = $(this).attr('src');
                    $(this).attr('src', src.replace('violet', 'white'));
                });
            }
        },
        function () {
            // On hover out
            if (!$(this).hasClass('active')) {
                $(this).find('.nav-icon').each(function () {
                    var src = $(this).attr('src');
                    $(this).attr('src', src.replace('white', 'violet'));
                });
            }
        }
    );

    // Ensure active items have the correct icon color on load
    $('.nav-item.active .nav-icon').each(function () {
        var src = $(this).attr('src');
        $(this).attr('src', src.replace('violet', 'white'));
    });
});

function formatRoleName(role) {
    // Replace underscores with spaces
    var formattedRole = role.replace(/_/g, " ");
    // Capitalize each word
    formattedRole = formattedRole.replace(/\b\w/g, function (char) {
        return char.toUpperCase();
    });
    return formattedRole;
}

function setSession(key, value) {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    $.ajax({
        type: "POST",
        url: "set_session",
        data: {
            key: key,
            value: value,
        },
    });
}
var loop_count = 0;
function add_serve() {
    loop_count++;
    if (loop_count > 14) {
        alert("Cannot add more then 15!");
    } else {
        $("#no_ser").hide();
        var html =
            "<tr id='serve_row_" +
            loop_count +
            "'><td><input type='text' class='form-control' name='party[]' value='' placeholder='Party To Serve'></td><td><select onChange='roleChangeUpdate(this)' class='form-control role-select' name='role[]'><option value='-'>Select...</option><option value='Association or Partnership'>Association or Partnership</option><option value='Authorized Person'>Authorized Person</option><option value='Business Organization, Form Unknown'>Business Organization, Form Unknown</option><option value='Corporation'>Corporation</option><option value='Defunct Corporation'>Defunct Corporation</option><option value='Estate'>Estate</option><option value='Fictitious'>Fictitious</option><option value='Individual'>Individual</option><option value='Joint Stock Company/Association'>Joint Stock Company/Association</option><option value='Minor'>Minor</option><option value='Occupant Prejudgment Claim'>Occupant Prejudgment Claim</option><option value='Public Entity'>Public Entity</option><option value='Sole Proprietorship'>Sole Proprietorship</option><option value='Trust'>Trust</option></select></td><td><input type='text' class='form-control' name='agent[]' placeholder='Registered Agent'></td> <td width='5%'><div class='btnsct'><a href='javascript:void(0)' class='pencl' style='background-color: red; color:white;' onclick='remove_more(" +
            loop_count +
            ")'><i class='fa fa-times' aria-hidden='true'></i></a></div></td></tr>";
        $("#serve_table").append(html);
    }
}
function remove_more(count, id = null) {
    if (id !== null) {
        $.ajax({
            type: "POST",
            url: "del_serves/" + id,
            type: "DELETE",
            success: (response) => {
                $("#serve_row_" + count).remove();
                window.location.reload();
            },
        });
    } else {
        $("#serve_row_" + count).remove();
    }
}

function step1() {
    $("#step1s").addClass("active");
    $("#step2s").removeClass("active");
    $("#step1").addClass("show active");
    $("#step2").removeClass("show active");
    $("#step1").attr("aria-selected", "true");
    $("#step2").attr("aria-selected", "false");
}

function validateFileType(input) {
    const file = input.files[0];
    if (file) {
        const fileExtension = file.name.split('.').pop().toLowerCase();
        const validExtensions = ['pdf', 'doc', 'docx'];

        if (!validExtensions.includes(fileExtension)) {
            toastr.error("Please select a PDF or DOC/DOCX file.");
            input.value = ''; // Clear the selected file
            return false;
        }
    }
    return true;
}

function stepaddress() {

    let btnDocument = $("#step-3-save-btn").html();

    $.ajax({
        type: "POST",
        url: "save_document_step",
        contentType: false,
        processData: false,
        beforeSend: function () {
            $("#step-3-save-btn").prop("disabled", true);
            $("#step-3-save-btn").html(
                '<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait'
            );
            openLoader();
        },
        success: (response) => {
            if (response.success == false) {
                $("#step-3-save-btn").prop("disabled", false).html(btnDocument);
                toastr.error(response.message);
                closeLoader();
            } else {
                window.location.reload();
            }
        },
        error: function (xhr) {

            toastr.error("Error uploading file: " + xhr.responseJSON.message);
            $("#step-3-save-btn").prop("disabled", false);
            $("#step-3-save-btn").html('Save & Next >');
            closeLoader();
        }
    });
}


function stepaddressform() {

    var allFormValue = $("#all_form").val();
    var formData = { all_form: allFormValue };

    $("[id^='form-']").each(function () {
        var itemId = $(this).data("id");
        var selectedValue = $(this).val();
        formData["form-" + itemId] = selectedValue;
    });
    $.ajax({
        type: "POST",
        url: "save_document_form_step",
        data: formData,
        beforeSend: function () {
            $("#step-3-save-btn").prop("disabled", true);
            $("#step-3-save-btn").html(
                '<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait'
            );
        },
        success: (response) => {
            window.location.reload();
        },
    });
}


function stepaddresssform() {
    var allFormValue = $("#all_form").val();
    var formData = { all_form: allFormValue };

    $("[id^='form-']:checked").each(function () {
        var itemId = $(this).data("id");
        var selectedValue = $(this).val();
        formData["form-" + itemId] = selectedValue;


        // Get the collapse field value for the selected radio button
        var collapseFieldId = "#collapse-" + itemId + "-" + selectedValue;
        var fieldName = $(collapseFieldId + " input[type='text']").attr("name"); // Get the field name
        formData[fieldName] = $(collapseFieldId + " input[type='text']").val(); // Assuming input type is text
    });
    $.ajax({
        type: "POST",
        url: "save_document_form_steps",
        data: formData,
        beforeSend: function () {
            $("#step-3-save-btn").prop("disabled", true);
            $("#step-3-save-btn").html('<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait');
        },
        success: (response) => {
            window.location.reload();
        },
    });
}



function roleChangeUpdate(elm) {
    if ($(elm).val() == "Authorized Person" || $(elm).val() == "Individual" || $(elm).val() == "Occupant Prejudgment Claim") {
        $(elm).parent().next().find("input").attr("required", false);
        $(elm).parent().next().find("input").attr("placeholder", "Not Mandatory");
    } else {
        $(elm).parent().next().find("input").attr("required", true);

        var str = "Registered Agent";

        switch ($(elm).val()) {
            case "Association or Partnership":
            case "Joint Stock Company/Association":
            case "Corporation":
                str = "Registered Agent";
                break;
            case "Public Entity":
            case "Business Organization, Form Unknown":
            case "Fictitious":
            case "Sole Proprietorship":
                str = "Person Autorized";
                break;
            case "Estate":
                str = "The executor or administrator of the Estate.";
                break;
            case "Trust":
                str = "Name of trustee.";
                break;
            case "Defunct Corporation":
                str = "State Official/Person Authorized";
                break;
            case "Minor":
                str = "Parent of legal guardian.";
                break;
            default:
                break;
        }

        $(elm).parent().next().find("input").attr("placeholder", str);
    }
}

$(document).ready(function (e) {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    $("#serve_form").submit(function (e) {
        e.preventDefault();
        var order_type = $('#order_type').val();
        var isValid = true;
        if ($('select[name="role[]"]').length === 0) {
            toastr.error("Please add at least one Serve Record.");
            return false;
        }
        $('select[name="role[]"]').each(function (index, element) {
            if(order_type == 'process_serving'){
                if ($(element).val() == "-") {
                    toastr.error("Please select a valid role in field #" + (index + 1));
                    isValid = false;
                }
            }
            
        });

        if (!isValid) {
            return false;
        }

        let form = new FormData(this);

        let ptrbtn = $('#serve').html();

        $('.serve-party-name').each(function(index) {
            let selectedOption = $(this).find('option:selected');
            let partyId = selectedOption.data('party-id');
            form.append('party_id[]', partyId ?? '');
        });

        $.ajax({
            type: "POST",
            url: "add_serve",
            data: form,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#serve").prop("disabled", true);
                $("#serve").html(
                    '<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait'
                );
                openLoader();
            },
            success: (response) => {
                if (response.success == false) {
                    $('#serve').html(ptrbtn);
                    $("#serve").prop("disabled", false);
                    toastr.error(response.message);
                    closeLoader();
                } else {
                    window.location.reload();
                }
            },
        });
    });

    $("#serve_form_subpoena").submit(function (e) {
        e.preventDefault();
        var order_type = $('#order_type').val();
        var isValid = true;
        if ($('select[name="role[]"]').length === 0) {
            toastr.error("Please add at least one Serve Record.");
            return false;
        }
        $('select[name="role[]"]').each(function (index, element) {
            if(order_type == 'process_serving'){
                if ($(element).val() == "-") {
                    toastr.error("Please select a valid role in field #" + (index + 1));
                    isValid = false;
                }
            }
            
        });

        if (!isValid) {
            return false;
        }

        let form = new FormData(this);

        let ptrbtn = $('#serve').html();

        $.ajax({
            type: "POST",
            url: "subpoena_add_serve",
            data: form,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#serve").prop("disabled", true);
                $("#serve").html(
                    '<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait'
                );
            },
            success: (response) => {
                if(response.success == false){
                    $('#serve').html(ptrbtn);
                    $("#serve").prop("disabled", false);
                    toastr.error(response.message);
                }else{
                    window.location.reload();
                }
            },
        });
    });
});
function add_free_serve() {
    $("#add_free_serve").modal("toggle");
}

function removeAddress(elm, e) {
    e.preventDefault();

    var nextSibling = $(elm).parent().next(".address-info");

    if (nextSibling.length > 0) {
        $(elm).parent().add(nextSibling).remove();
    } else {
        $(elm).parent().remove();
    }
}

function leadClientChange(elm, e, id) {
    e.preventDefault();
    var checked = $(elm).is(":checked");

    if (checked) {
        $("#party_modal_billing_code_change").show();
        $("#p_bcode_change").prop("required", true);
    } else {
        $("#party_modal_billing_code_change").hide();
        $("#p_bcode_change").prop("required", false);
    }

    $("#party_form_id").val(id);
    $("#change_party").modal("show");
}

function addressTypeUpdate(elm) {
    if ($(elm).val() == "Residence") {
        $(elm).next().addClass("d-none");
    } else {
        $(elm).next().removeClass("d-none");
    }
}

function addExistingParty(id, checkbox){
    if ($(checkbox).is(':checked')) {
        $.ajax({
            type: "POST",
            url: "add_existing_party",
            data: {id:id, _token: $('meta[name="csrf-token"]').attr("content")},
            beforeSend: function () {
                openLoader();
            },
            success: (response) => {
                if (response.status) {
                    toastr.success("Party Added");
                    window.location.reload();
                } else {
                    var str = "";
                    $.each(response.errors, function (fieldName, errorMessages) {
                        str += errorMessages + "<br>";
                    });
                    toastr.error(str);
                }
            },
            complete: function () {
                closeLoader();
            }
        });
    } else {
        $.ajax({
            type: "POST",
            url: "delete_existing_party",
            data: {id:id, _token: $('meta[name="csrf-token"]').attr("content")},
            beforeSend: function () {
                openLoader();
            },
            success: (response) => {
                if (response.status) {
                    toastr.success("Party Deleted");
                    window.location.reload();
                } else {
                    var str = "";
                    $.each(response.errors, function (fieldName, errorMessages) {
                        str += errorMessages + "<br>";
                    });
                    toastr.error(str);
                }
            },
            complete: function () {
                closeLoader();
            }
        });
    }
    
}
$(document).ready(function () {
    var addressVal = 50;

    $("#change_party_form").on("submit", function (e) {
        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
            type: "POST",
            url: "change_party_lead",
            data: formData,
            contentType: "application/x-www-form-urlencoded; charset=UTF-8",
            processData: true, // Process the data
            success: function (response) {
                window.location.reload();
            },
        });
    });

    $(".add-more-address").on("click", function (e) {
        e.preventDefault();

        var id = $(this).data("id");

        $("#address_wrapper_" + id).append(`
    
      <div class="d-flex align-items-center justify-content-start">
        <select onchange="addressTypeUpdate(this)" name="business_type[${id}][]" class=" col-sm-2 form-control" id="business_type_${id}_${addressVal}">
            <option value="Residence">Residence</option>
            <option value="Business">Business</option>
        </select>
        <input type="text" name="s_add_business_name[${id}][]"
        class="form-control my-2 ml-2 col-sm-4 d-none"
        id="address_business_name_${id}_${addressVal}"
        placeholder="Business Name">

        <input type="text" name="s_add[${id}][]"
        oninput="addressVal('#address_${id}_${addressVal}')"
        class="form-control my-2 ml-2 col-sm-5"
        id="address_${id}_${addressVal}"
        placeholder="Address">
        <input type="hidden" name="state[${id}][]" id="state${id}_${addressVal}" >
        <input type="hidden" name="city[${id}][]" id="city${id}_${addressVal}" >
        <input type="hidden" name="zip[${id}][]" id="zip${id}_${addressVal}" >
        <input type="hidden" name="unit[${id}][]" id="unit${id}_${addressVal}" >
        <a href="#!" class="col-sm-1 text-right ml-auto" onclick="removeAddress(this, event)" style="color: #000"><i class="fa fa-times" aria-hidden="true"></i></a>
      </div>
    `);

        addressVal++;
    });

    oldElm = "";

    $("#edit_address_form").on("submit", function (e) {
        e.preventDefault();
    
        var str = "";

        str = $("#addressFull").val();
        if (currentElm) {
            oldElm = currentElm;
        }
        var targetElm = currentElm ? currentElm : oldElm;
        let parts = [
            str,
            $("#unitSuite").val(),
            $("#cityAddress").val(),
            $("#stateAddress option:selected").text() + ' ' + $("#zipAddress").val()
        ].filter(Boolean);
        str = parts.join(', ');

        if ($("#unitSuite").val() != "") {
            $(targetElm).next().next().next().next().val($("#unitSuite").val());
        }

        if ($("#cityAddress").val() != "") {
            $(targetElm).next().next().val($("#cityAddress").val());
        }

        $(targetElm).next().val($("#stateAddress").val());

        if ($("#zipAddress").val() != "") {
            $(targetElm).next().next().next().val($("#zipAddress").val());
        }

        $(targetElm).val(str);

        if ($("#addressType").val() != "Residence") {
            $(targetElm).prev().val($("#businessName").val());
        } else {
            $(targetElm).prev().val("");
        }

        $(targetElm).prev().prev().val($("#addressType").val());

        addressTypeUpdate($(targetElm).prev().prev());

        $("#edit_address_modal").modal("hide");
        $("#edit_address_form")[0].reset();
        $("#business-name-wrapper").show();

        currentElm = "";
    });

    $("#add_free_serve").on("hidden.bs.modal", function (e) {
        elementToUpdateServe = "";
    });

    $("#edit_address_modal").on("hidden.bs.modal", function (e) {
        elementToUpdateServe = "";

        $("#edit_address_form")[0].reset();
        $("#business-name-wrapper").show();
        if (currentElm != "") {
            $(currentElm).val("");
        }
    });

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    $("#add_free_serve_form").submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize(); // Serialize the form data

        $.ajax({
            type: "POST",
            url: "add_partyd",
            data: formData,
            contentType: "application/x-www-form-urlencoded; charset=UTF-8",
            processData: true, // Process the data
            success: function (response) {
                $("#add_free_serve_form")[0].reset();
                $("#add_free_serve").modal("toggle");
                $('#no_of_party option[value="-"]').attr("selected", "selected");
                $('#no_of_party_subp option[value="-"]').attr("selected", "selected");
                $(".serve-party-name").append(
                    "<option value=" + response.name + ">" + response.name + "</option>"
                );

                if (elementToUpdateServe !== "") {
                    $(elementToUpdateServe)
                        .find('option[value="new"]')
                        .removeAttr("selected");

                    $(elementToUpdateServe)
                        .find('option[value="' + response.name + '"]')
                        .attr("selected", "selected");
                }

            },
        });
    });
});

function attorney() {
    $("#attorney_modal").modal("toggle");
}

$(document).ready(function (e) {
});

$(document).ready(function (e) {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    $("#add_attorney").submit(function (e) {
        e.preventDefault();
        let form = new FormData(this);
        var user_id = $("#user_id").val();
        form.append("user_id", user_id);
        $.ajax({
            type: "POST",
            url: "add_attorney",
            data: form,
            contentType: false,
            processData: false,
            beforeSend: function () {
                openLoader();
            },
            success: (response) => {
                if (response.status) {
                    $("#attorney_modal").modal("toggle");
                    $("#selected-attorney").val(response.data.id);
                    $("#att_select").append(
                        "<option value='" +
                        response.data.name +
                        "'>" +
                        response.data.name +
                        "</option>"
                    );
                    $('#att_select option[value="' + response.data.name + '"]').attr(
                        "selected",
                        "selected"
                    );

                    var attorneyInfoList = document.getElementById("attorney-info-list");
                    attorneyInfoList.innerHTML = `
                    <li class="listhdng">Attorney Name & Bar ID:</li>
                    <li id="s_bid">${response.data.name + ", " + response.data.b_id
                        }</li>
                    <li class="listhdng">Firm Name:</li>
                    <li id="s_afm">${response.data.firm_name}</li>
                    <li class="listhdng">Firm Address:</li>
                    <li id="s_fa">${response.data.street_address}</li>
                    <li class="listhdng">City, State, Zip Code:</li>
                    <li id="s_csz">${[
                            response.data.city,
                            response.data.state,
                            response.data.zip,
                        ].join(", ")}</li>
                    <li class="listhdng">Email :</li>
                    <li id="s_em">${response.data.email}</li>
                    <li class="listhdng">Phone :</li>
                    <li id="s_ph">${response.data.phone}</li>
                    `;

                    dynamicData.s_name = response.data.name;
                    dynamicData.s_bid = response.data.b_id;
                    dynamicData.s_afm = response.data.firm_name;
                    dynamicData.s_fa = response.data.street_address;
                    dynamicData.s_city = response.data.city;
                    dynamicData.s_state = response.data.state;
                    dynamicData.s_zip = response.data.zip;
                    dynamicData.s_em = response.data.email;
                    dynamicData.s_ph = response.data.phone;

                    $(".modify-attorney-wrapper").addClass("d-flex");
                    $(".modify-attorney-wrapper").removeClass("d-none");

                    toastr.success("Attorney Added");

                    // Reset the form
                    $("#add_attorney")[0].reset();
                } else {
                    var str = "";
                    $.each(response.errors, function (fieldName, errorMessages) {
                        str += errorMessages + "<br>";
                    });
                    toastr.error(str);
                }
            },
            complete: function () {
                closeLoader();
            },
        });
    });

    $("#add_attorney_subpoena").submit(function (e) {
        e.preventDefault();
        let form = new FormData(this);
        $.ajax({
            type: "POST",
            url: "subpoena_add_attorney",
            data: form,
            contentType: false,
            processData: false,
            success: (response) => {
                if (response.status) {
                    $("#attorney_modal").modal("toggle");
                    $("#selected-attorney").val(response.data.id);
                    $("#att_select_subpoena").append(
                        "<option value='" +
                        response.data.name +
                        "' data-id='" + response.data.id +
                        "'>" +
                        response.data.name +
                        "</option>"
                    );
                    $('#att_select_subpoena option[data-id="' + response.data.id + '"]').attr(
                        "selected",
                        "selected"
                    );

                    var attorneyInfoList = document.getElementById("attorney-info-list");
                    attorneyInfoList.innerHTML = `
                    <li class="listhdng">Attorney Name & Bar ID:</li>
                    <li id="s_bid">${response.data.name + ", " + response.data.b_id
                                }</li>
                    <li class="listhdng">Firm Name:</li>
                    <li id="s_afm">${response.data.firm_name}</li>
                    <li class="listhdng">Firm Address:</li>
                    <li id="s_fa">${response.data.street_address}</li>
                    <li class="listhdng">City, State, Zip Code:</li>
                    <li id="s_csz">${[
                        response.data.city,
                        response.data.state_code,
                        response.data.zip
                    ].filter(Boolean).join(", ")}</li>
                    <li class="listhdng">Email :</li>
                    <li id="s_em">${response.data.email}</li>
                    <li class="listhdng">Phone :</li>
                    <li id="s_ph">${response.data.phone}</li>
                    `;

                    dynamicData.s_name = response.data.name;
                    dynamicData.s_bid = response.data.b_id;
                    dynamicData.s_afm = response.data.firm_name;
                    dynamicData.s_fa = response.data.street_address;
                    dynamicData.s_city = response.data.city;
                    dynamicData.s_state = response.data.state;
                    dynamicData.s_zip = response.data.zip;
                    dynamicData.s_em = response.data.email;
                    dynamicData.s_ph = response.data.phone;

                    $(".modify-attorney-wrapper").addClass("d-flex");
                    $(".modify-attorney-wrapper").removeClass("d-none");

                    toastr.success("Attorney Added");

                    // Reset the form
                    $("#add_attorney_subpoena")[0].reset();
                } else {
                    var str = "";
                    $.each(response.errors, function (fieldName, errorMessages) {
                        str += errorMessages + "<br>";
                    });
                    toastr.error(str);
                }
            },
        });
    });

    var dynamicData = {
        s_bid: "",
        s_afm: "",
        s_fa: "",
        s_city: "",
        s_state: "",
        s_zip: "",
        s_em: "",
        s_ph: "",
    };

    $("#update-attorney").on("click", function (e) {
        e.preventDefault();

        var s_name = $("#s_name_input").val();
        var s_bid = $("#s_bid_input").val();
        var s_afm = $("#s_afm_input").val();
        var s_fa = $("#s_fa_input").val();
        var s_city = $("#s_city_input").val();
        var s_state = $("#s_state_input").val();
        var s_zip = $("#s_zip_input").val();
        var s_em = $("#s_em_input").val();
        var s_ph = $("#s_ph_input").val();

        if (
            s_name === "" ||
            s_bid === "" ||
            s_afm === "" ||
            s_fa === "" ||
            s_city === "" ||
            s_state === "" ||
            s_zip === "" ||
            s_em === "" ||
            s_ph === ""
        ) {
            return toastr.error("Please fill in the fields carefully");
        } else {
            var formData = new FormData();
            formData.append("s_id", $("#selected-attorney").val());
            formData.append("s_name", s_name);
            formData.append("s_bid", s_bid);
            formData.append("s_afm", s_afm);
            formData.append("s_fa", s_fa);
            formData.append("s_city", s_city);
            formData.append("s_state", s_state);
            formData.append("s_zip", s_zip);
            formData.append("s_em", s_em);
            formData.append("s_ph", s_ph);

            $.ajax({
                type: "POST",
                url: "update_attorney",
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function () {
                    openLoader();
                },
                success: (response) => {
                    if (response) {
                        var attorneyInfoList =
                            document.getElementById("attorney-info-list");
                        attorneyInfoList.innerHTML = `
              <li class="listhdng">Attorney Name & Bar ID:</li>
              <li id="s_bid">${s_name + " " + s_bid}</li>
              <li class="listhdng">Firm Name:</li>
              <li id="s_afm">${s_afm}</li>
              <li class="listhdng">Firm Address:</li>
              <li id="s_fa">${s_fa}</li>
              <li class="listhdng">City, State, Zip Code:</li>
              <li id="s_csz">${[s_city, s_state, s_zip].join(", ")}</li>
              <li class="listhdng">Email :</li>
              <li id="s_em">${s_em}</li>
              <li class="listhdng">Phone :</li>
              <li id="s_ph">${s_ph}</li>
            `;

                        dynamicData.s_name = s_name;
                        dynamicData.s_bid = s_bid;
                        dynamicData.s_afm = s_afm;
                        dynamicData.s_fa = s_fa;
                        dynamicData.s_city = s_city;
                        dynamicData.s_state = s_state;
                        dynamicData.s_zip = s_zip;
                        dynamicData.s_em = s_em;
                        dynamicData.s_ph = s_ph;

                        $("#modify-attorney").trigger("click");

                        toastr.success("Attorney has been updated successfully");
                    }
                },
                error: function (xhr) {
                    let errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach(function (key) {
                        toastr.error(errors[key][0]);
                    });
                },
                complete: function () {
                    closeLoader();
                },
            });
        }
    });

    $("#update-attorney_subpoena").on("click", function (e) {
        e.preventDefault();

        var s_name = $("#s_name_input").val();
        var s_bid = $("#s_bid_input").val();
        var s_afm = $("#s_afm_input").val();
        var s_fa = $("#s_fa_input").val();
        var s_city = $("#s_city_input").val();
        var s_state = $("#s_state_input").val();
        var s_state_code = $("#s_state_input option:selected").text();
        var s_zip = $("#s_zip_input").val();
        var s_em = $("#s_em_input").val();
        var s_ph = $("#s_ph_input").val();

        if (
            s_name === "" ||
            s_bid === "" ||
            s_afm === "" ||
            s_fa === "" ||
            s_city === "" ||
            s_state === "" ||
            s_zip === "" ||
            s_em === "" ||
            s_ph === ""
        ) {
            return toastr.error("Please fill in the fields carefully");
        } else {
            var formData = new FormData();
            formData.append("s_id", $("#selected-attorney").val());
            formData.append("s_name", s_name);
            formData.append("s_bid", s_bid);
            formData.append("s_afm", s_afm);
            formData.append("s_fa", s_fa);
            formData.append("s_city", s_city);
            formData.append("s_state", s_state);
            formData.append("s_zip", s_zip);
            formData.append("s_em", s_em);
            formData.append("s_ph", s_ph);

            $.ajax({
                type: "POST",
                url: "subpoena_update_attorney",
                data: formData,
                contentType: false,
                processData: false,
                success: (response) => {
                    if (response) {
                        var attorneyInfoList =
                            document.getElementById("attorney-info-list");
                        attorneyInfoList.innerHTML = `
              <li class="listhdng">Attorney Name & Bar ID:</li>
              <li id="s_bid">${s_name + " " + s_bid}</li>
              <li class="listhdng">Firm Name:</li>
              <li id="s_afm">${s_afm}</li>
              <li class="listhdng">Firm Address:</li>
              <li id="s_fa">${s_fa}</li>
              <li class="listhdng">City, State, Zip Code:</li>
              <li id="s_csz">${[s_city, s_state_code, s_zip].join(", ")}</li>
              <li class="listhdng">Email :</li>
              <li id="s_em">${s_em}</li>
              <li class="listhdng">Phone :</li>
              <li id="s_ph">${s_ph}</li>
            `;

                        dynamicData.s_name = s_name;
                        dynamicData.s_bid = s_bid;
                        dynamicData.s_afm = s_afm;
                        dynamicData.s_fa = s_fa;
                        dynamicData.s_city = s_city;
                        dynamicData.s_state = s_state_code;
                        dynamicData.s_zip = s_zip;
                        dynamicData.s_em = s_em;
                        dynamicData.s_ph = s_ph;

                        $("#modify-attorney-subpoena").trigger("click");

                        toastr.success("Attorney has been updated successfully");
                    }
                },
            });
        }
    });

    $("#modify-attorney").on("change", function (e) {
        var checkbox = this;
        var attorneyInfoList = document.getElementById("attorney-info-list");

        if (checkbox.checked) {
            $("#update-attorney").removeClass("d-none");
            const text = $("#s_bid").html();
            const text2 = $("#s_csz").html();

            const parts = text.split(", ");
            const bid = parts[parts.length - 1];
            const name = parts.slice(0, parts.length - 1).join(" ");

            const parts2 = text2.split(", ");
            const zip = parts2[parts2.length - 1];
            const state = parts2[parts2.length - 2];
            const city = parts2[parts2.length - 3];

            dynamicData = {
                s_name: name,
                s_bid: bid,
                s_afm: $("#s_afm").html(),
                s_fa: $("#s_fa").html(),
                s_city: city,
                s_state: state,
                s_zip: zip,
                s_em: $("#s_em").html(),
                s_ph: $("#s_ph").html(),
            };
            // Replace list items with input boxes
            attorneyInfoList.innerHTML = `
            <li class="listhdng">Attorney Name & Bar ID:</li>
            <li>
              <div class="input-group">
                  <input style="flex: 2; type="text" class="form-control" id="s_name_input" placeholder="Enter Attorney Name" value="${dynamicData.s_name}">
                  <div class="input-group-append mr-2">
                  </div>
                  <input style="flex: 1; type="text" class="form-control" id="s_bid_input" placeholder="Enter Bar ID" value="${dynamicData.s_bid}">
              </div>
            </li>
            <li class="listhdng">Firm Name:</li>
            <li><input type="text" class="form-control" id="s_afm_input" placeholder="Enter Firm Name" value="${dynamicData.s_afm}"></li>
            <li class="listhdng">Firm Address:</li>
            <li><input type="text" class="form-control" id="s_fa_input" placeholder="Enter Firm Address" value="${dynamicData.s_fa}"></li>
            <li class="listhdng">City, State, Zip Code:</li>
            <li>
              <div class="input-group">
                  <input style="flex: 2; type="text" class="form-control" id="s_city_input" placeholder="Enter City" value="${dynamicData.s_city}">
                  <input style="flex: 1; type="text" class="form-control" id="s_state_input" placeholder="Enter State" value="${dynamicData.s_state}">
                  <input style="flex: 1; type="text" class="form-control" id="s_zip_input" placeholder="Enter Zip" value="${dynamicData.s_zip}">
              </div>
            </li>
            <li class="listhdng">Email :</li>
            <li><input type="text" class="form-control" id="s_em_input" placeholder="Enter Email" value="${dynamicData.s_em}"></li>
            <li class="listhdng">Phone :</li>
            <li><input type="text" class="form-control" id="s_ph_input" placeholder="Enter Phone" value="${dynamicData.s_ph}"></li>
        `;
        } else {
            $("#update-attorney").addClass("d-none");
            // Reset to default list items
            attorneyInfoList.innerHTML = `
            <li class="listhdng">Attorney Name & Bar ID:</li>
            <li id="s_bid">${dynamicData.s_name + ", " + dynamicData.s_bid}</li>
            <li class="listhdng">Firm Name:</li>
            <li id="s_afm">${dynamicData.s_afm}</li>
            <li class="listhdng">Firm Address:</li>
            <li id="s_fa">${dynamicData.s_fa}</li>
            <li class="listhdng">City, State, Zip Code:</li>
            <li id="s_csz">${[
                    dynamicData.s_city,
                    dynamicData.s_state,
                    dynamicData.s_zip,
                ].join(", ")}</li>
            <li class="listhdng">Email :</li>
            <li id="s_em">${dynamicData.s_em}</li>
            <li class="listhdng">Phone :</li>
            <li id="s_ph">${dynamicData.s_ph}</li>
        `;
        }
    });

    $("#att_select").change(function () {
        var id = $(this).find(":selected").data('id');

        if (id !== "") {
            $.ajax({
                type: "GET",
                url: "get_attorney/" + id,
                beforeSend: function () {
                    openLoader();
                    $("#update-attorney").addClass("d-none");
                },
                success: (response) => {
                    if (response) {
                        if (response.table == 'attorney') {
                            $("#selected-attorney").val(response.data.id);
                        } else if (response.table == 'orderAttorneyAddress') {
                            $("#selected-attorney").val(response.data.attorney_id);
                        }
                        $(".modify-attorney-wrapper").removeClass("d-none");
                        $(".modify-attorney-wrapper").addClass("d-flex");
                        $("#s_bid").text(response.data.name + ", " + response.data.b_id);
                        $("#s_afm").text(response.data.firm_name);
                        if (response.table == 'attorney') {
                            $("#s_fa").text(response.data.street_address);
                        } else if (response.table == 'orderAttorneyAddress') {
                            $("#s_fa").text(response.data.address);
                        }
                        $("#s_csz").text(
                            [response.data.city, response.data.state, response.data.zip]
                                .filter(Boolean)
                                .join(", ")
                        );
                        $("#s_em").text(response.data.email);
                        $("#s_ph").text(response.data.phone);
                        toastr.success("Attorney has been set successfully");
                    } else {
                        closeLoader();
                    }
                },
                error: function (xhr) {
                    closeLoader();
                },
                complete: function () {
                    closeLoader();
                },
            });
        } else {
            $(".modify-attorney-wrapper").addClass("d-none");
            $(".modify-attorney-wrapper").removeClass("d-flex");

            if ($("#modify-attorney").is(":checked")) {
                $("#modify-attorney").trigger("click");
            }

            $("#s_bid").text("-");
            $("#s_em").text("-");
            $("#s_ph").text("-");
            $("#s_afm").text("-");
            $("#s_fa").text("-");
            $("#s_csz").text("-");
        }
    });

    $("#modify-attorney-subpoena").on("change", function (e) {
        var checkbox = this;
        var attorneyInfoList = document.getElementById("attorney-info-list");
 
        if (checkbox.checked) {
            $("#update-attorney_subpoena").removeClass("d-none");
            const text = $("#s_bid").html();
            const text2 = $("#s_csz").html();
 
            const parts = text.split(", ");
            const bid = parts[parts.length - 1];
            const name = parts.slice(0, parts.length - 1).join(" ");
 
            const parts2 = text2.split(", ");
            const zip = parts2[parts2.length - 1];
            const state = parts2[parts2.length - 2];
            const city = parts2[parts2.length - 3];
 
            dynamicData = {
                s_name: name,
                s_bid: bid,
                s_afm: $("#s_afm").html(),
                s_fa: $("#s_fa").html(),
                s_city: city,
                s_state: state,
                s_zip: zip,
                s_em: $("#s_em").html(),
                s_ph: $("#s_ph").html(),
            };
            // Replace list items with input boxes
            attorneyInfoList.innerHTML = `
            <li class="listhdng">Attorney Name & Bar ID:</li>
            <li>
              <div class="input-group">
                  <input style="flex: 2; type="text" class="form-control" id="s_name_input" placeholder="Enter Attorney Name" value="${dynamicData.s_name}">
                  <div class="input-group-append mr-2">
                  </div>
                  <input style="flex: 1; type="text" class="form-control" id="s_bid_input" placeholder="Enter Bar ID" value="${dynamicData.s_bid}">
              </div>
            </li>
            <li class="listhdng">Firm Name:</li>
            <li><input type="text" class="form-control" id="s_afm_input" placeholder="Enter Firm Name" value="${dynamicData.s_afm}"></li>
            <li class="listhdng">Firm Address:</li>
            <li><input type="text" class="form-control" id="s_fa_input" placeholder="Enter Firm Address" value="${dynamicData.s_fa}"></li>
            <li class="listhdng">City, State, Zip Code:</li>
            <li>
              <div class="input-group">
                  <input style="flex: 2;" type="text" class="form-control" id="s_city_input" placeholder="Enter City" value="${dynamicData.s_city}">
                  <select style="flex: 1;" class="form-control" name="state" id="s_state_input" required>
                        <option value="">Select...</option>
                    </select>
                  <input style="flex: 1;" type="text" class="form-control" id="s_zip_input" placeholder="Enter Zip" value="${dynamicData.s_zip}">
              </div>
            </li>
            <li class="listhdng">Email :</li>
            <li><input type="text" class="form-control" id="s_em_input" placeholder="Enter Email" value="${dynamicData.s_em}"></li>
            <li class="listhdng">Phone :</li>
            <li><input type="text" class="form-control" id="s_ph_input" placeholder="Enter Phone" value="${dynamicData.s_ph}"></li>
        `;
            if(states){
                $.each(states, function (key, value) {
                    let selected = (dynamicData.s_state == value.code) ? 'selected' : '';
                    $('#s_state_input').append(`<option value="${value.name}" ${selected}>${value.code}</option>`);
                });
            }
        } else {
            $("#update-attorney_subpoena").addClass("d-none");
            // Reset to default list items
            attorneyInfoList.innerHTML = `
            <li class="listhdng">Attorney Name & Bar ID:</li>
            <li id="s_bid">${dynamicData.s_name + ", " + dynamicData.s_bid}</li>
            <li class="listhdng">Firm Name:</li>
            <li id="s_afm">${dynamicData.s_afm}</li>
            <li class="listhdng">Firm Address:</li>
            <li id="s_fa">${dynamicData.s_fa}</li>
            <li class="listhdng">City, State, Zip Code:</li>
            <li id="s_csz">${[
                    dynamicData.s_city,
                    dynamicData.s_state,
                    dynamicData.s_zip
                ].filter(Boolean).join(", ")}</li>
            <li class="listhdng">Email :</li>
            <li id="s_em">${dynamicData.s_em}</li>
            <li class="listhdng">Phone :</li>
            <li id="s_ph">${dynamicData.s_ph}</li>
        `;
        }
    });

    $("#att_select_subpoena").change(function () {
        var id = $(this).find(":selected").data('id');

        if (id !== "") {
            $.ajax({
                type: "GET",
                url: "subpoena_get_attorney/" + id,
                success: (response) => {
                    if (response) {
                        if(response.table == 'attorney'){
                            $("#selected-attorney").val(response.data.id);
                        }else if(response.table == 'orderAttorneyAddress'){
                            $("#selected-attorney").val(response.data.attorney_id);
                        }
                        $(".modify-attorney-wrapper").removeClass("d-none");
                        $(".modify-attorney-wrapper").addClass("d-flex");
                        $("#s_bid").text(response.data.name + ", " + response.data.b_id);
                        $("#s_afm").text(response.data.firm_name);
                        if(response.table == 'attorney'){
                            $("#s_fa").text(response.data.street_address);
                        }else if(response.table == 'orderAttorneyAddress'){
                            $("#s_fa").text(response.data.address);
                        }
                        $("#s_csz").text(
                            [response.data.city, response.data.state_details.code, response.data.zip]
                                .filter(Boolean)
                                .join(", ")
                        );
                        $("#s_em").text(response.data.email);
                        $("#s_ph").text(response.data.phone);
                        toastr.success("Attorney has been set successfully");
                    }
                },
            });
        } else {
            $(".modify-attorney-wrapper").addClass("d-none");
            $(".modify-attorney-wrapper").removeClass("d-flex");

            if ($("#modify-attorney").is(":checked")) {
                $("#modify-attorney").trigger("click");
            }

            $("#s_bid").text("-");
            $("#s_em").text("-");
            $("#s_ph").text("-");
            $("#s_afm").text("-");
            $("#s_fa").text("-");
            $("#s_csz").text("-");
        }
    });
});

$(document).ready(function (e) {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    $("#case_form").submit(function (e) {
        e.preventDefault();
        let form = new FormData($(this)[0]);

        if (!$("#no-attorney").prop("checked")) {
            if ($("#c_num").val() == "" || $(".jur_select").val() == "default") {
                return toastr.error("Please fill in fields carefully");
            }
        }

        if ($('#ca_court').val() == 0) {
            return toastr.error("Please type appropiate Zipcode");
        }

        $.ajax({
            type: "POST",
            url: "/add_case",
            data: form,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#step-1-save-btn").prop("disabled", true);
                $("#step-1-save-btn").html(
                    '<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait'
                );
                openLoader();
            },
            success: function (response) {
                toastr.success("Case Added");

                window.location.reload();
            },
        });
    });

    $("#case_form_subpoena").submit(function (e) {
        e.preventDefault();
        let form = new FormData($(this)[0]);

        if (!$("#no-attorney").prop("checked")) {
            if ($("#c_num").val() == "" || $(".jur_select").val() == "default") {
                return toastr.error("Please fill in fields carefully");
            }
        }

        if ($('#ca_court').val() == 0) {
            return toastr.error("Please type appropiate Zipcode");
        }

        $.ajax({
            type: "POST",
            url: "/subpoena_add_case",
            data: form,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#step-1-save-btn").prop("disabled", true);
                $("#step-1-save-btn").html(
                    '<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait'
                );
            },
            success: function (response) {
                toastr.success("Case Added");

                window.location.reload();
            },
        });
    });

    $(".prev-btn").on("click", function (e) {
        e.preventDefault();

        $.ajax({
            type: "GET",
            url: "add_case_prev_step",
            beforeSend: function () {
                openLoader();
            },
            success: (response) => {
                window.location.reload();
            },
        });
    });

    $("#c_num").change(function () {
        var ccase = $(this).val();

        if (ccase !== '') {
            $.ajax({
                type: "GET",
                url: "get_case/" + ccase,
                beforeSend: function () {
                    openLoader();
                },
                success: (response) => {
                    if (response.id) {
                        var user_id = response.attorneyRow.owner_id ? response.attorneyRow.owner_id : response.attorneyRow.admin_id;
                        $("#user_id").val(user_id).trigger('change');
                        get_attorney(response.attorneyRow.id);
                        $("#c_ti").attr("readonly", "readonly");
                        $("#c_ti").val(response.case_title);
                        $(".jur_select").val(response.jurisdiction).trigger('change').prop('disabled', true);
                        $('#att_select option[value="' + response.attorney + '"]').attr(
                            "selected",
                            "selected"
                        );

                        $("#selected-attorney").val(response.attorneyRow.id);
                        var attorney_id = response.attorneyRow ? response.attorneyRow.id : '';
                        $.ajax({
                            type: "GET",
                            url: "get_attorney/" + attorney_id,
                            success: (response) => {
                                if (response) {
                                    $(".modify-attorney-wrapper").addClass("d-flex");
                                    $(".modify-attorney-wrapper").removeClass("d-none");

                                    $("#s_bid").text(response.data.name + ", " + response.data.b_id);
                                    $("#s_afm").text(response.data.firm_name);
                                    if (response.table == 'attorney') {
                                        $("#s_fa").text(response.data.street_address);
                                    } else if (response.table == 'orderAttorneyAddress') {
                                        $("#s_fa").text(response.data.address);
                                    }
                                    $("#s_csz").text(
                                        [response.data.city, response.data.state, response.data.zip]
                                            .filter(Boolean)
                                            .join(", ")
                                    );
                                    $("#s_em").text(response.data.email);
                                    $("#s_ph").text(response.data.phone);
                                }
                            },
                            complete: function () {
                                closeLoader();
                            }
                        });
                    } else {
                        $("#c_ti").removeAttr("readonly", "readonly");
                        $("#c_ti").val("");
                        $("#c_ju").show();
                        $(".jur_select").val("").trigger('change').prop('disabled', false);
                        $("#c_juii").css("display", "none");
                        $("#c_jui").val("");
                        $('#att_select').val("");
                        $("#s_bid").text("-");
                        $("#s_na").text("-");
                        $("#s_em").text("-");
                        $("#s_ph").text("-");
                        $("#s_afm").text("-");
                        $("#s_fa").text("-");
                        $("#s_csz").text("-");

                        $(".jur_select").prop("disabled", false);
                        $("#c_ti").prop("disabled", false);
                        $("#user_id option").prop('selected', false);
                        closeLoader();
                    }
                },
            });
        } else {
            $("#c_ti").removeAttr("readonly", "readonly");
            $("#c_ti").val("");
            $("#c_ju").show();
            $(".jur_select").val("").trigger('change').prop('disabled', false);
            $("#c_juii").css("display", "none");
            $("#c_jui").val("");
            $('#att_select option[value="default"]').attr(
                "selected",
                "selected"
            );
            $("#s_bid").text("-");
            $("#s_na").text("-");
            $("#s_em").text("-");
            $("#s_ph").text("-");
            $("#s_afm").text("-");
            $("#s_fa").text("-");
            $("#s_csz").text("-");

            $(".jur_select").prop("disabled", false);
            $("#c_ti").prop("disabled", false);
            $("#user_id option").prop('selected', false);
        }
    });

    $("#c_num_subpoena").change(function () {
        var ccase = $(this).val();

        if( ccase !== '') {
            $.ajax({
                type: "GET",
                url: "get_case_subpoena/" + ccase,
                success: (response) => {
                    if (response.id) {
                        $("#c_ti").attr("readonly", "readonly");
                        $("#c_ti").val(response.case_title);
                        $(".jur_select").val(response.jurisdiction).trigger('change').prop('disabled', true);
                        $('#att_select_subpoena option[value="' + response.attorney + '"]').attr(
                            "selected",
                            "selected"
                        );
    
                        $("#selected-attorney").val(response.attorneyRow.id);
                        var attorney_id = response.attorneyRow ? response.attorneyRow.id : '';
                        $.ajax({
                            type: "GET",
                            url: "subpoena_get_attorney/" + attorney_id,
                            success: (response) => {
                                if (response) {
                                    $(".modify-attorney-wrapper").addClass("d-flex");
                                    $(".modify-attorney-wrapper").removeClass("d-none");
    
                                    $("#s_bid").text(response.data.name + ", " + response.data.b_id);
                                    $("#s_afm").text(response.data.firm_name);
                                    if(response.table == 'attorney'){
                                        $("#s_fa").text(response.data.street_address);
                                    }else if(response.table == 'orderAttorneyAddress'){
                                        $("#s_fa").text(response.data.address);
                                    }
                                    $("#s_csz").text(
                                        [response.data.city, response.data.state_details.code, response.data.zip]
                                            .filter(Boolean)
                                            .join(", ")
                                    );
                                    $("#s_em").text(response.data.email);
                                    $("#s_ph").text(response.data.phone);
                                }
                            },
                        });
                    } else {
                        $("#c_ti").removeAttr("readonly", "readonly");
                        $("#c_ti").val("");
                        $("#c_ju").show();
                        $(".jur_select").val("").trigger('change').prop('disabled', false);
                        $("#c_juii").css("display", "none");
                        $("#c_jui").val("");
                        $('#att_select_subpoena option[value="default"]').attr("selected", "selected");
                        $("#s_bid").text("-");
                        $("#s_na").text("-");
                        $("#s_em").text("-");
                        $("#s_ph").text("-");
                        $("#s_afm").text("-");
                        $("#s_fa").text("-");
                        $("#s_csz").text("-");

                        $(".jur_select").prop("disabled", false);
                        $("#c_ti").prop("disabled", false);
                    }
                },
            });
        } else {
            $("#c_ti").removeAttr("readonly", "readonly");
            $("#c_ti").val("");
            $("#c_ju").show();
            $(".jur_select").val("").trigger('change').prop('disabled', false);
            $("#c_juii").css("display", "none");
            $("#c_jui").val("");
            $('#att_select_subpoena option[value="default"]').attr(
              "selected",
              "selected"
            );
            $("#s_bid").text("-");
            $("#s_na").text("-");
            $("#s_em").text("-");
            $("#s_ph").text("-");
            $("#s_afm").text("-");
            $("#s_fa").text("-");
            $("#s_csz").text("-");

            $(".jur_select").prop("disabled", false);
            $("#c_ti").prop("disabled", false);
        }
    });

    $("#record_form").submit(function (e) {
        e.preventDefault();
        // Clear previous error messages
        $(".error-message").text("");
        // Client-side validation
        let valid = true;
        const fields = [
            { id: "#county_name", name: "county_name", errorId: "#error-county_name", message: "County name is required." },
            { id: "#document_type", name: "document_type", errorId: "#error-document_type", message: "Document type is required." }
        ];

        fields.forEach(field => {
            if ($(field.id).val().trim() === "" || ($(field.id).is("select") && $(field.id).val() === "")) {
                $(field.errorId).text(field.message);
                valid = false;
            }
        });

        if (!valid) return;

        let form = new FormData($(this)[0]);

        $.ajax({
            type: "POST",
            url: "/add_record_form",
            data: form,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#step-1-save-btn").prop("disabled", true);
                $("#step-1-save-btn").html(
                    '<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait'
                );
            },
            success: function (response) {
                toastr.success("Record Added");
                window.location.reload();
            },
            error: function (xhr) {
                // Handle server-side validation errors
                let errors = xhr.responseJSON.errors;
                Object.keys(errors).forEach(function (key) {
                    $(`#error-${key}`).text(errors[key][0]);
                });
                $("#step-1-save-btn").prop("disabled", false).html("Save & Next");
            }
        });
    });

    $("#upload_document").submit(function (e) {
        e.preventDefault();
        var formData = new FormData(this); // Serialize the form data

        $.ajax({
            type: "POST",
            url: "add_record_document",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (!response) {
                    toastr.error("Error uploading please try again");
                } else {
                    toastr.success("Document Uploaded");
                    window.location.reload();
                }

            },
            error: function (response) {
                if (response.status === 422) {
                    var errors = response.responseJSON.errors;
                    if (errors.document_name) {
                        $('#document_name_error').text(errors.document_name[0]);
                    }
                    if (errors.document_file) {
                        $('#document_file_error').text(errors.document_file[0]);
                    }
                }
            }
        });
    });

    $("#another_record_form").submit(function (e) {
        e.preventDefault();
        let form = new FormData($(this)[0]);

        $.ajax({
            type: "POST",
            url: "/another_record_form",
            data: form,
            contentType: false,
            processData: false,
            success: function (response) {
                toastr.success("Another Record Added");
                window.location.reload();
            },

        });
    });

    $("#final_step_record").submit(function (e) {
        e.preventDefault();
        let form = new FormData($(this)[0]);

        // Get the selected radio button's data-type attribute
        let selectedRadio = $("input[name='optradios']:checked");
        let attemptType = selectedRadio.data('type');

        // Append the data-type to the FormData object
        form.append('data_type', attemptType);

        $.ajax({
            type: "POST",
            url: "/final_record",
            data: form,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#step-1-save-btn").prop("disabled", true);
                $("#step-1-save-btn").html(
                    '<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait'
                );
            },
            success: function (response) {
                if (response.status) {
                    toastr.success(response.message);
                    window.location.reload();
                } else {
                    toastr.error(response.message)
                }
            },
        });
    });
});

function resetModalFields() {
    document.getElementById("party_modal_org_name").value = "";
    document.getElementById("p_role").value = "";
    document.getElementById("p_lclient_no").checked = true;
    document.getElementById("p_type_p").checked = true;
    document.getElementById("party_modal_org_fname").style.display = "block";
    document.getElementById("party_modal_org_mid_name").style.display = "block";
    document.getElementById("party_modal_org_last_name").style.display = "block";
    document.getElementById("party_modal_org_name").style.display = "none";
    document.getElementById("party_modal_org_suffix").style.display = "block";
    document.getElementById("party_modal_billing_code").style.display = "none";
    $("#addparty").modal("hide");
}

function addPartyModalChange(type) {
    if (type == "org") {
        document.getElementById("party_modal_org_fname").style.display = "none";
        document.getElementById("party_modal_org_mid_name").style.display = "none";
        document.getElementById("party_modal_org_last_name").style.display = "none";
        document.getElementById("party_modal_org_name").style.display = "block";
        document.getElementById("party_modal_org_suffix").style.display = "none";
    } else {
        document.getElementById("party_modal_org_fname").style.display = "block";
        document.getElementById("party_modal_org_mid_name").style.display = "block";
        document.getElementById("party_modal_org_last_name").style.display =
            "block";
        document.getElementById("party_modal_org_name").style.display = "none";
        document.getElementById("party_modal_org_suffix").style.display = "block";
    }
}

$(document).ready(function (e) {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    $("#add_party_form").submit(function (e) {
        e.preventDefault();
        let form = new FormData(this);
        $.ajax({
            type: "POST",
            url: "add_party",
            data: form,
            contentType: false,
            processData: false,
            beforeSend: function () {
                openLoader();
            },
            success: (response) => {
                if (response.status) {

                    toastr.success("Party Added");

                    window.location.reload();
                } else {
                    var str = "";
                    $.each(response.errors, function (fieldName, errorMessages) {
                        str += errorMessages + "<br>";
                    });
                    toastr.error(str);
                }
            },
            complete: function () {
                closeLoader();
            }
        });
    });
});

$(document).ready(function (e) {
    var elementToUpdateServe = "";
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    $("#edit_party_formp").submit(function (e) {
        e.preventDefault();
        let form = new FormData(this);
        $.ajax({
            type: "POST",
            url: "edit_party",
            data: form,
            contentType: false,
            processData: false,
            success: (response) => {
                if (response.status) {
                    toastr.success("Party Updated");
                    window.location.reload();
                } else {
                    var str = "";
                    $.each(response.errors, function (fieldName, errorMessages) {
                        str += errorMessages + "<br>";
                    });
                    toastr.error(str);
                }
            },
        });
    });
    $("#edit_party_formo").submit(function (e) {
        e.preventDefault();
        let form = new FormData(this);
        $.ajax({
            type: "POST",
            url: "edit_party",
            data: form,
            contentType: false,
            processData: false,
            success: (response) => {
                if (response.status) {
                    toastr.success("Party Updated");

                    window.location.reload();
                } else {
                    var str = "";
                    $.each(response.errors, function (fieldName, errorMessages) {
                        str += errorMessages + "<br>";
                    });
                    toastr.error(str);
                }
            },
        });
    });
});

function edit_party(id) {
    $.get({
        url: "get_party/" + id,
        success: function (response) {
            if (response.type == "person") {
                $("#editpartyp").modal("toggle");
                $("#pe_id").val(response.id);
                $("#pe_name").val(response.name);
                $('#pe_role option[value="' + response.role + '"]').attr(
                    "selected",
                    "selected"
                );
                $('#pe_sfx option[value="' + response.sfx + '"]').attr(
                    "selected",
                    "selected"
                );
                $("input[name='role_type'][value='" + response.role_type + "']").prop("checked", true);;

                if (response.l_client == "no") {
                    $("input[name='pe_lclient'][value='no']").prop("checked", true);
                } else {
                    $("input[name='pe_lclient'][value='yes']").prop("checked", true);
                    $("#pparty_modal_billing_code").show();
                    $("#pep_bcode").val(response.b_code);
                }
            } else {
                $("#editpartyo").modal("toggle");
                $("#po_id").val(response.id);
                $("#pe_nam").val(response.name);
                $('#pe_role option[value="' + response.role + '"]').attr(
                    "selected",
                    "selected"
                );
                if (response.l_client == "no") {
                    $("input[name='pe_lclient'][value='no']").prop("checked", true);
                } else {
                    $("input[name='pe_lclient'][value='yes']").prop("checked", true);
                    document.getElementById("ppparty_modal_billing_code").style.display =
                        "block";
                    $("#pe_bcode").val(response.b_code);
                }
            }
        },
    });
}

function addPartyLeadClient(data) {
    if (data == "yes") {
        document.getElementById("party_modal_billing_code").style.display = "block";
    } else {
        document.getElementById("party_modal_billing_code").style.display = "none";
    }
}

function editPartyLeadClient(data) {
    if (data == "yes") {
        document.getElementById("pparty_modal_billing_code").style.display =
            "block";
    } else {
        document.getElementById("pparty_modal_billing_code").style.display = "none";
    }
}

function editPartyLeadCliento(data) {
    if (data == "yes") {
        document.getElementById("ppparty_modal_billing_code").style.display =
            "block";
    } else {
        document.getElementById("ppparty_modal_billing_code").style.display =
            "none";
    }
}

function del_party(id) {
    swal({
        title: "Are you sure To Delete?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            let _token = $("input[name=_token]").val();
            $.ajax({
                url: "del_party/" + id,
                type: "DELETE",
                data: {
                    _token: _token,
                },
                success: function (response) {
                    if (response) {
                        $("#pa_" + id).remove();
                        toastr.error("Party was Deleted.");
                        window.location.reload();
                    }
                },
            });
        } else {
            swal("Your Record is Safe.", {
                icon: "success",
            });
        }
    });
}

function addNewPartyToServe(elm) {
    elementToUpdateServe = elm;
    let _token = $("input[name=_token]").val();
    $.ajax({
        url: "check_party/" + $(elm).val(),
        type: "GET",
        data: {
            _token: _token,
        },
        beforeSend: function () {
            openLoader();
        },
        success: function (response) {
            if (response) {
                $(elm).parent().next().next().find("select").val("-");
                $(elm).parent().next().next().next().find("input").val("");

                if (response.role_type != null) {
                    $(elm)
                        .parent()
                        .parent()
                        .find(".servee-role-type select")
                        .val(response.role_type)
                        .addClass("custom-readonly")
                        .attr("readonly", true);
                } else {
                    $(elm)
                        .parent()
                        .parent()
                        .find(".servee-role-type select")
                        .removeClass("custom-readonly")
                        .attr("readonly", false);
                }
            }
        },
        error: function (xhr, status, error) {
            $(elm)
                .parent()
                .parent()
                .find(".servee-role-type select")
                .removeClass("custom-readonly")
                .attr("readonly", false);

            $(elm).parent().next().next().find("select").val("-");
            $(elm).parent().next().next().next().find("input").val("");
        },
        complete: function () {
            closeLoader();
        }
    });

    if ($(elm).val() == "new") {
        add_free_serve();
    }
}

function fetchPartyToSubpoena(elm) {
    elementToUpdateServe = elm;
    let _token = $("input[name=_token]").val();
    $.ajax({
        url: "subpoena_check_party/" + $(elm).val(),
        type: "GET",
        data: {
            _token: _token,
        },
        success: function (response) {
            if (response) {
                $(elm).parent().next().next().find("select").val("-");
                $(elm).parent().next().next().next().find("input").val("");

                if (response.role_type != null) {
                    $(elm)
                        .parent()
                        .parent()
                        .find(".servee-role-type select")
                        .val(response.role_type)
                        .addClass("custom-readonly")
                        .attr("readonly", true);
                } else {
                    $(elm)
                        .parent()
                        .parent()
                        .find(".servee-role-type select")
                        .removeClass("custom-readonly")
                        .attr("readonly", false);
                }
            }
        },
        error: function (xhr, status, error) {
            $(elm)
                .parent()
                .parent()
                .find(".servee-role-type select")
                .removeClass("custom-readonly")
                .attr("readonly", false);

            $(elm).parent().next().next().find("select").val("-");
            $(elm).parent().next().next().next().find("input").val("");
        },
    });

    if ($(elm).val() == "new") {
        add_free_serve();
    }
}
$(document).ready(function () {
    $("#p_role").on("change", function (e) {
        if ($(this).val() == "Defendant") {
            $('input[name="role_type"][value="defendant"]').prop("checked", true);
            $('input[name="role_type"]').prop("readonly", true);
        } else if ($(this).val() == "Plaintiff") {
            $('input[name="role_type"]').prop("readonly", true);
            $('input[name="role_type"][value="plaintiff"]').prop("checked", true);
        } else {
            $('input[name="role_type"]').prop("readonly", false);
        }
    });

    $(".dynamic_se").select2({
        tags: true,
        selectOnClose: true,
    });

    $(".document_type_se").select2({
        selectOnClose: true,
    });

    function initializeSelect2(selectElementObj) {
        selectElementObj.select2({
            tags: true,
            selectOnClose: true,
        });

        selectElementObj.on("select2:select", function (e) {
            // Triggered when a tag is selected (existing or newly created)
            var selectedTag = e.params.data.text;

            addNewPartyToServe(this);
        });
    }

    function initializeSelect2Subpoena(selectElementObj) {
        selectElementObj.select2({
            tags: true,
            selectOnClose: true,
        });

        selectElementObj.on("select2:select", function (e) {
            // Triggered when a tag is selected (existing or newly created)
            var selectedTag = e.params.data.text;

            fetchPartyToSubpoena(this);
        });
    }

    $(".serve-party-name").each(function () {
        initializeSelect2($(this));
    });

    $("#no_of_party").on("change", function () {
        var rowCount = parseInt($(this).val());
        var currentRowCount = $("#myTable tbody tr").length;
        var totalRowCount = currentRowCount + rowCount;
        if (totalRowCount > 15) {
            toastr.error(
                "You can add only " + (currentRowCount - rowCount) + " Serve."
            );
        } else {
            $("#no_ser").hide();
            $("#serve_table").empty();
            for (var i = 0; i < rowCount; i++) {
                var html =
                    "<tr id='serve_row_" +
                    i +
                    "'><td><select class='form-control serve-party-name'   name='party[]'><option value='-'>Select...</option>  @php $par = [DB::table('parties')->get()]; @endphp @foreach ($par as $pars) <option value='{{ $pars->name }}'>{{ $pars->name }}</option>@endforeach</select></td><td class='servee-role-type'><select class='form-control' name='servee_role_type[]'><option value='defendant'>Defendant</option><option value='plaintiff'>Plaintiff</option><option selected value='witness'>Witness</option><option value='deponent'>Deponent</option><option value='Appellant'>Appellant</option><option value='Claimant'>Claimant</option><option value='Cross-Complainant'>Cross-Complainant</option><option value='Cross-Defendant'>Cross-Defendant</option><option value='Guardian Ad Litem'>Guardian Ad Litem</option><option value='Intervenor'>Intervenor</option><option value='Judgment Creditor'>Judgment Creditor</option><option value='Judgment Debtor'>Judgment Debtor</option><option value='Non-Party'>Non-Party</option><option value='Petitioner'>Petitioner</option><option value='Real Parties in Interest'>Real Parties in Interest</option><option value='Requester'>Requester</option><option value='Respondent'>Respondent</option></select></td><td><select onChange='roleChangeUpdate(this)' class='form-control role-select' name='role[]'><option value='-'>Select...</option><option value='Association or Partnership'>Association or Partnership</option><option value='Authorized Person'>Authorized Person</option><option value='Business Organization, Form Unknown'>Business Organization, Form Unknown</option><option value='Corporation'>Corporation</option><option value='Defunct Corporation'>Defunct Corporation</option><option value='Estate'>Estate</option><option value='Fictitious'>Fictitious</option><option value='Individual'>Individual</option><option value='Joint Stock Company/Association'>Joint Stock Company/Association</option><option value='Minor'>Minor</option><option value='Occupant Prejudgment Claim'>Occupant Prejudgment Claim</option><option value='Public Entity'>Public Entity</option><option value='Sole Proprietorship'>Sole Proprietorship</option><option value='Trust'>Trust</option></select></td><td><input type='text' class='form-control' name='agent[]' placeholder='Registered Agent'></td><td width='5%'><div class='btnsct'><a href='javascript:void(0)' class='pencl' style='background-color: red; color:white;' onclick='remove_more(" +
                    i +
                    ")'><i class='fa fa-times' aria-hidden='true'></i></a></div></td></tr>";
                $("#serve_table").append(html);

                initializeSelect2($("#serve_row_" + i + " .serve-party-name"));
                $.ajax({
                    type: "GET",
                    url: "get_party_all",
                    dataType: "json",
                    beforeSend: function () {
                        openLoader();
                    },
                    success: function (data) {
                        var partySelect = $("#serve_table").find("select[name='party[]']");
                        partySelect.empty();
                        partySelect.append("<option value=''>Select...</option>");
                        $.each(data.data, function (index, item) {
                            if(item.serve_party == 1){
                                partySelect.append($("<option>").text(item.name).val(item.name));
                            }
                        });
                    },
                    error: function (xhr, status, error) {
                        toastr.error("Error fetching the parties. Please try again")
                    },
                    complete: function () {
                        closeLoader();
                    }
                });
            }
        }
    });

    $("#no_of_party_subp").on("change", function () {
        var rowCount = parseInt($(this).val());
        rowCount = 1;
        var currentRowCount = $("#myTable tbody tr").length;
        var totalRowCount = currentRowCount + rowCount;
        if (totalRowCount > 15) {
            toastr.error(
                "You can add only " + (currentRowCount - rowCount) + " Serve."
            );
        } else {
            $("#no_ser").hide();
            $("#serve_table").empty();
            for (var i = 0; i < rowCount; i++) {
                var html =
                    "<tr id='serve_row_" +
                    i +
                    "'><td><select class='form-control serve-party-name'   name='party[]' required><option value='-'>Select...</option>  @php $par = [DB::table('parties')->get()]; @endphp @foreach ($par as $pars) <option value='{{ $pars->name }}'>{{ $pars->name }}</option>@endforeach</select></td><td class='servee-role-type'><select class='form-control' name='servee_role_type[]'><option value='defendant'>Defendant</option><option value='plaintiff'>Plaintiff</option><option value='witness' selected>Witness</option><option value='deponent'>Deponent</option></select></td><td class='d-none'><select onChange='roleChangeUpdate(this)' class='form-control role-select' name='role[]'><option value='-'>Select...</option><option value='Association or Partnership'>Association or Partnership</option><option value='Authorized Person'>Authorized Person</option><option value='Business Organization, Form Unknown'>Business Organization, Form Unknown</option><option value='Corporation'>Corporation</option><option value='Defunct Corporation'>Defunct Corporation</option><option value='Estate'>Estate</option><option value='Fictitious'>Fictitious</option><option value='Individual'>Individual</option><option value='Joint Stock Company/Association'>Joint Stock Company/Association</option><option value='Minor'>Minor</option><option value='Occupant Prejudgment Claim'>Occupant Prejudgment Claim</option><option value='Public Entity'>Public Entity</option><option value='Sole Proprietorship'>Sole Proprietorship</option><option value='Trust'>Trust</option></select></td><td><input type='text' class='form-control' name='agent[]' placeholder='Registered Agent'></td><td width='5%' class='d-none'><div class='btnsct'><a href='javascript:void(0)' class='pencl' style='background-color: red; color:white;' onclick='remove_more(" +
                    i +
                    ")'><i class='fa fa-times' aria-hidden='true'></i></a></div></td></tr>";
                $("#serve_table").append(html);

                initializeSelect2Subpoena($("#serve_row_" + i + " .serve-party-name"));
                $.ajax({
                    type: "GET",
                    url: "subpoena_get_party_all",
                    dataType: "json",
                    success: function (data) {
                        var partySelect = $("#serve_table").find("select[name='party[]']");
                        partySelect.empty();
                        partySelect.append("<option value=''>Select...</option>");
                        $.each(data, function (index, item) {
                            partySelect.append($("<option>").text(item.name).val(item.name));
                        });
                    },
                    error: function (xhr, status, error) {
                        toastr.error("Error fetching the parties. Please try again")
                    },
                });
            }
        }
    });
});

function tab_documents() {
    $("#step3s").removeClass("active");
    $("#step4s").addClass("active");
    $("#step3").removeClass("show active");
    $("#step4").addClass("show active");
    $("#step3").attr("aria-selected", "false");
    $("#step4").attr("aria-selected", "true");
}
$(".dynamic").change(function () {
    var id = $(this)
        .attr("id")
        .replace(/[^0-9]/g, "");
    var category = $(this).val();
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // Check if the selected category is "-"
    if (category === "-") {
        // Hide the second dropdown and clear its options
        $("#cddfs" + id).addClass("col-md-12");
        $("#cddfs" + id).removeClass("col-md-4");
        $("#cddss" + id).hide();
        $("#secondSelec" + id).empty();
    } else {
        // Show the second dropdown
        $("#cddfs" + id).removeClass("col-md-12");
        $("#cddfs" + id).addClass("col-md-4");
        $("#cddss" + id).show();

        // Make the AJAX request to populate the second dropdown
        $.ajax({
            type: "POST",
            url: "get-options",
            data: { category: category },
            success: function (data) {
                $("#secondSelec" + id).empty();

                // Add the "Select Title" option as the first option
                $("#secondSelec" + id).append(new Option("Select Document", "-"));

                $.each(data, function (index, document) {
                    $("#secondSelec" + id).append(new Option(document, document));
                });
            },
        });
    }
});
$(".dynamic_sd").change(function () {
    var id = $(this)
        .attr("id")
        .replace(/[^0-9]/g, "");
    var category = $(this).val();
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    if (category === "-") {
        $("#cdfs" + id).addClass("col-md-12");
        $("#cdfs" + id).removeClass("col-md-4");
        $("#cdss" + id).hide();
        $("#second" + id).empty();
    } else {
        $("#cdfs" + id).removeClass("col-md-12");
        $("#cdfs" + id).addClass("col-md-4");
        $("#cdss" + id).show();
        $.ajax({
            type: "POST",
            url: "get-options",
            data: { category: category },
            beforeSend: function () {
                openLoader();
            },
            success: function (data) {
                $("#second" + id).empty();

                $("#second" + id).append(new Option("Select Title", "-"));

                $.each(data, function (index, document) {
                    $("#second" + id).append(new Option(document, document));
                });
            },
            complete: function () {
                closeLoader();
            }
        });
    }
});

function d_upload(id) {
    var s_no = $("#s_id_" + id).val();
    var type = $("#firstSelec" + id).val();
    var title = $("#secondSelec" + id).val();
    var fileInput = $("#d_file_" + id)[0];
    var file = fileInput.files[0];
    if (title === "-") {
        toastr.error("Please select a document.");
        return;
    }
    if (!file) {
        toastr.error("Please select a file.");
        return;
    }
    // Validate the file type before proceeding with the upload
    if (!validateFileType(fileInput)) {
        return; // If the file type is invalid, stop the upload process
    }
    var formData = new FormData();
    formData.append("s_no", s_no);
    formData.append("title", title);
    formData.append("file", file);
    formData.append("type", type);
    $.ajax({
        type: "POST",
        url: "add_d",
        data: formData,
        contentType: false,
        processData: false,
        beforeSend: function () {
            $("#d_upload_" + id).prop("disabled", true);
            $("#d_upload_" + id).html(
                '<span id="spinner" class="fa fa-spinner fa-spin"></span>'
            );
        },
        success: function (response) {
            $('.document-type-select').each(function () {
                var $select = $(this);

                // Check if the option with the given value exists in the current select
                if ($select.find('option[value="' + type + '"]').length) {
                    // If it exists, select the option
                    $select.find('option[value="' + type + '"]').attr("selected", "selected");
                } else {
                    // If it doesn't exist, create a new option and append it to the select element
                    $select.append(
                        $('<option>', {
                            value: type,
                            text: type,
                            selected: true // Automatically select the new option
                        })
                    );
                }
            });

            $(".document-name-wrapper").show();
            $(".court-defined-document").addClass("col-md-4");
            $(".court-defined-document").removeClass("col-md-12");
            $(".document-type-select").attr("disabled", true);

            $("#d_file_" + id).val("");
            $("#s_d_table_" + id).append(
                "<tr id='s_d_r_" +
                response.id +
                "' ><td><a style='color: red; text-decoration:none;' href='get-order-files/" +
                response.id +
                "' target='_blank'>" +
                response.document +
                "</a></td><td width='5%'><div class='btnsct'><a href='javascript:void(0)' class='pencl' style='background-color: red; color:white;' onclick='del_document(" +
                response.id +
                ")'><i class='fa fa-times' aria-hidden='true'></i></a> </div> </td></tr>"
            );
            $("#dd").append(
                "<tr><td>" +
                response.s_name.p_t_serve +
                "</td><td><a style='color: red; text-decoration:none;' href='uploads/" +
                response.document +
                "' target='_blank'>" +
                response.document +
                "</a></td></tr>"
            );
            $("#d_upload").prop("disabled", false);
            $("#d_upload").html(
                '<i class="fa fa-cloud-upload mr-1"aria-hidden="true"></i>'
            );

            $.ajax({
                type: "POST",
                url: "get-options",
                data: { category: type },
                success: function (data) {
                    $(".dynamic_se").empty();

                    // Add the "Select Title" option as the first option
                    $(".dynamic_se").append(new Option("Select Document", "-"));

                    $.each(data, function (index, document) {
                        $(".dynamic_se").append(new Option(document, document));
                    });
                },
            });

            toastr.success("Document inserted successfully.");
        },
        error: function (xhr) {
        },
        complete: function () {
            // After the request is complete (whether it's successful or not)
            $("#d_upload_" + id).prop("disabled", false);
            $("#d_upload_" + id).html(
                '<i class="fa fa-cloud-upload mr-1" aria-hidden="true"></i>'
            );
        },
    });
}
function sd_d_upload(id) {
    var title = $("#second" + id).val();
    var type = $("#first" + id).val();
    var fileInput = $("#sd_d_file_" + id)[0];
    var file = fileInput.files[0];
    if (title === "-") {
        toastr.error("Please select a document.");
        return;
    }
    if (!file) {
        toastr.error("Please select a file.");
        return;
    }
    var formData = new FormData();
    formData.append("title", title);
    formData.append("file", file);
    formData.append("type", type);
    $.ajax({
        type: "POST",
        url: "add_dd",
        data: formData,
        contentType: false,
        processData: false,
        beforeSend: function () {
            $("#sd_d_upload_" + id).prop("disabled", true);
            $("#sd_d_upload_" + id).html(
                '<span id="spinner" class="fa fa-spinner fa-spin"></span>'
            );
            openLoader();
        },
        success: function (response) {
            $("#first" + id + ' option[value="' + type + '"]').attr(
                "selected",
                "selected"
            );
            $("#first" + id).attr("disabled", true);
            $("#second" + id + ' option[value="-"]').attr("selected", "selected");
            $("#second" + id)
                .val("-")
                .trigger("change.select2");
            $("#sd_d_file_" + id).val("");
            $("#sd_s_d_table_" + id).append(
                "<tr id='s_d_r_" +
                response.id +
                "'><td><a class='serving_document' href='get-order-files/" +
                response.id +
                "' target='_blank'>" +
                response.document +
                "</a></td><td width='5%'><div class='btnsct'><a href='javascript:void(0)' class='pencl' style='background-color: red; color:white;' onclick='del_document(" +
                response.id +
                ")'><i class='fa fa-times' aria-hidden='true'></i></a> </div> </td></tr>"
            );
            $("#dd").append(
                "<tr ><td>-</td><td><a style='color: red; text-decoration:none;' href='uploads/" +
                response.document +
                "' target='_blank'>" +
                response.document +
                "</a></td></tr>"
            );
            $("#sd_d_upload_").prop("disabled", false);
            $("#sd_d_upload_").html(
                '<i class="fa fa-cloud-upload mr-1"aria-hidden="true"></i>'
            );
            toastr.success("Document inserted successfully.");
        },
        error: function (xhr) {
        },
        complete: function () {
            // After the request is complete (whether it's successful or not)
            $("#sd_d_upload_" + id).prop("disabled", false);
            $("#sd_d_upload_" + id).html(
                '<i class="fa fa-cloud-upload mr-1" aria-hidden="true"></i>'
            );
            closeLoader();
        },
    });
}

function del_document(id) {
    swal({
        title: "Are you sure To Delete?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            let _token = $("input[name=_token]").val();
            $.ajax({
                url: "del_document/" + id,
                type: "DELETE",
                data: {
                    _token: _token,
                },
                success: function (response) {
                    if (response) {
                        if ($("#ss_d_r_" + id).length) {
                            $("#ss_d_r_" + id).remove();
                        }
                        if ($("#s_d_r_" + id).length) {
                            $("#s_d_r_" + id).remove();
                        }
                        if ($("#ddd" + id).length) {
                            $("#ddd" + id).remove();
                        }
                        toastr.error("Document was Deleted");
                    }
                },
                error: function (xhr, status, error) {
                    toastr.error("Error deleting the document.");
                },
            });
        } else {
            swal("Your Record is Safe.", {
                icon: "success",
            });
        }
    });
}

function deleteOrder(elm, id) {
    swal({
        title: "Are you sure To Delete?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            $.ajax({
                type: "delete",
                url: "del-order/" + id,
                success: (response) => {
                    if (response) {

                        toastr.success("Order deleted successfully");

                        window.location.reload();
                    }
                },
            });
        } else {
            swal("Your Record is Safe.", {
                icon: "success",
            });
        }
    });
}

$(document).ready(function (e) {
    let table = new DataTable("#draft-order-table", {
        responsive: true,
        searching: true,
        wrap: true,
    });

    let table2 = new DataTable("#pending-order-table", {
        order: [[0, 'desc']],
        responsive: true,
        searching: true,
        wrap: true,
    });

    let table3 = new DataTable("#order-details-table", {
        responsive: true,
        searching: true,
        wrap: true,
    });

    let table4 = new DataTable("#doc-details-table", {
        responsive: true,
        searching: true,
        wrap: true,
    });

    let commonDatatable = new DataTable(".common-datatable", {
        responsive: true,
        searching: true,
        wrap: true,
    });

    $("#addressType").on("change", function (e) {
        e.preventDefault();

        if ($(this).val() == "Residence") {
            $("#business-name-wrapper").hide();
        } else {
            $("#business-name-wrapper").show();
        }
    });

    $("#addressType2").on("change", function (e) {
        e.preventDefault();
        $("#business-name-wrapper2").toggleClass('d-none', $(this).val() === "Residence");

    });

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    $("#add_address").on("submit", function (e) {
        e.preventDefault();
        var form = $(this).serialize();
        $.ajax({
            type: "POST",
            url: "upd_serve",
            data: form,
            beforeSend: function () {
                $('.error_address_place_order').html('');
                $('div').removeClass('error_address_place_order');
                $("#address-save-btn").prop("disabled", true);
                $("#address-save-btn").html(
                    '<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait'
                );
                openLoader();
            },
            success: (response) => {
                if (response) {
                    toastr.success("Servee Info Added");
                    window.location.reload();
                }
            },
            error: function (response) {
                if (response.status === 422) {
                    $("#address-save-btn").prop("disabled", false);
                    $("#address-save-btn").html("Save & Next >");
                    closeLoader();
                    const errors = response.responseJSON.errors;

                    $.each(errors, function (field, messages) {

                        if (field.length) {
                            $('.' + field).addClass('error_address_place_order');

                            // Combine all messages into a single string with line breaks
                            let allMessages = Array.isArray(messages) ? messages.join('<br>') : messages;

                            // Update the target element's content with the messages
                            toastr.error(allMessages);
                            $('.' + field).html(allMessages);

                        }
                    });
                }
            },
        });
    });

    $("#add_address_subpoena").on("submit", function (e) {
        e.preventDefault();
        var form = $(this).serialize();
        $.ajax({
            type: "POST",
            url: "subpoena_upd_serve",
            data: form,
            beforeSend: function () {
                $('.error_address_place_order').html('');
                $('div').removeClass('error_address_place_order');
                $("#address-save-btn").prop("disabled", true);
                $("#address-save-btn").html(
                    '<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait'
                );
            },
            success: (response) => {
                if (response) {
                    toastr.success("Servee Info Added");
                    window.location.reload();
                }
            },
            error: function (response) {
                if (response.status === 422) {
                    $("#address-save-btn").prop("disabled", false);
                    $("#address-save-btn").html("Save & Next >");
                    const errors = response.responseJSON.errors;

                    $.each(errors, function (field, messages) {                                                

                        if (field.length) {                           
                            $('.'+field).addClass('error_address_place_order');

                            // Combine all messages into a single string with line breaks
                            let allMessages = Array.isArray(messages) ? messages.join('<br>') : messages;
                    
                            // Update the target element's content with the messages
                            toastr.error(allMessages);
                            $('.'+field).html(allMessages);
                    
                        }
                    });
                }
            },
        });
    });
    // Initialize the DataTable with the desired ordering
    $('#pending-order').DataTable({
        "order": [[0, 'desc']], // Set default order to descending by the first column (change index if necessary)
    });
});

function draft() {
    $.ajax({
        type: "get",
        url: "save-as-draft",
        beforeSend: function () {
            $(".save-as-draft").prop("disabled", true);
            $(".save-as-draft").html(
                '<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait'
            );
        },
        success: (response) => {
            window.location.href = "/draft-order";
        },
    });
}

$(document).ready(function (e) {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    $(".optradio").click(function () {
        var type = $(this).data("type");
        var index = $(this).data("index");
        var key = $(this).data("key");
        $("#attempt_type_" + index + "_" + key).val(type);
    });

    $(".optradios").click(function () {
        var type = $(this).data("type");
        var index = $(this).data("index");
        var key = $(this).data("key");
        $("#attempt_types_" + index + "_" + key).val(type);
    });

    $("#order_details").on("submit", function (e) {
        e.preventDefault();
        var form = $(this).serialize();
        $.ajax({
            type: "POST",
            url: "final_step",
            data: form,
            beforeSend: function () {
                openLoader();
            },
            complete: function () {
                closeLoader();
            },
            success: (response) => {
                var id = response.order_id;
                window.location.href = 'submitted-order/' + id;
            },
            error: () => {
                toastr.error("Submission Errror! Please try again");
                closeLoader();
            },
        });
    });



    $("#subpoena_order_details").on("submit", function (e) {
        e.preventDefault();
        var form = $(this).serialize();
        $.ajax({
            type: "POST",
            url: "subpoena_order_step",
            data: form,
            beforeSend: function () {
                openLoader();
            },
            success: (response) => {
                if (response) {
                    processFormsAndSave(response, form);
                }
            },
            error : function(error){
                closeLoader();
            }
        });
    });

    async function processFormsAndSave(response, form) {
        var formDetails = response;
        var counter = 0;
        for (const servee of response.subpoena_form) {
            await fillForm(servee.form.file_path, servee, false, null, null, formDetails);
            counter++;

            // Check if all the forms have been processed
            if (counter === response.subpoena_form.length) {
                // Trigger the AJAX call after the last form is processed
                $.ajax({
                    type: "POST",
                    url: "ldmax-subpoena-save",
                    data: form,
                    complete: function () {
                        closeLoader();
                    },
                    success: (resp) => {
                        var id = resp.id;
                        toastr.success("Order Details Added", "", {
                            timeOut: 3000, // Duration for which the toastr is displayed
                            closeButton: true // Optional: adds a close button to the toastr
                        });
                        window.location.href = 'submitted-subpoena-order/' + id;
                    },
                });
            }
        }
    }


    $("#subpoena_final").on("submit", function (e) {
        e.preventDefault();
        var form = $(this).serialize();
        $.ajax({
            type: "POST",
            url: "subpoena_final_step",
            data: form,
            success: (response) => {
                window.location.reload();
            },
            error: () => {
                toastr.error("Error while submitting. Please try again");
            },
        });
    });


    $("#document_form").on("submit", function (e) {
        e.preventDefault();
        let btnDocument = $("#step-3-save-btn").html();
        var form = $(this).serialize();
        $.ajax({
            type: "POST",
            url: "save_document_form_steps",
            data: form,
            beforeSend: function () {
                $("#step-3-save-btn").prop("disabled", true);
                $("#step-3-save-btn").html('<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait');
            },
            success: (response) => {
                window.location.reload();
            },
            error: function (xhr) {
                $("#step-3-save-btn").prop("disabled", false).html(btnDocument);
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    toastr.error(xhr.responseJSON.message);
                } else {
                    toastr.error("An unknown error occurred.");
                }
            },
        });
    });



    $('#county_name').change(function (e) {
        getDocument();
    });
});

function getDocument() {
    var county_id = $('#county_name').val();

    $.ajax({
        url: '/get-document/' + county_id,
        type: 'GET',
        success: function (response) {
            var selected_doc_id = response.selected_doc_id
            delete response.selected_doc_id;
            var options = '<option value="">Select Document</option>';
            $.each(response, function (index, docs) {
                options += '<option value="' + docs.document_type + '">' + docs.document_type + '</option>';
            });
            $('#document_type').html(options);

            if (selected_doc_id != '') {
                $('#document_type').val(selected_doc_id);
            }
        }
    });
}

var imagePath;
var signatureData;
var signatureType;
function update_variables(servee, isMc25 = false, newpath = null, mc25Text, attachment, formDetails) {
    var baseUrl = window.location.origin;
    var folderLocationUrl = baseUrl + '/forms/';
    // Retrieve and parse the JSON data
    var configData = JSON.parse(document.getElementById('config-data').textContent);
    var mcSubFormWordCount = configData.mcSubFormWordCount;

    var mcSubFormWordCount045_info_docs = configData.mcSubFormWordCount045_info_docs;
    var mcSubFormWordCount045_business_details = configData.mcSubFormWordCount045_business_details;
    var mcSubFormWordCount045_attorney_details = configData.mcSubFormWordCount045_attorney_details;
    var mcSubFormWordCount045_other_terms = configData.mcSubFormWordCount045_other_terms;

    var mcSubFormWordCount040_matters = configData.mcSubFormWordCount040_matters;
    var mcSubFormWordCount040_attorney_details = configData.mcSubFormWordCount040_attorney_details;
    var mcSubFormWordCount040_other_terms = configData.mcSubFormWordCount040_other_terms;

    var mcSubFormWordCount035_other_records = configData.mcSubFormWordCount035_other_records;
    var mcSubFormWordCount035_other_attorney_details = configData.mcSubFormWordCount035_other_attorney_details;
    var mcSubFormWordCount035_other_terms = configData.mcSubFormWordCount035_other_terms;

    var subp30Filepath = formsConfig[subp_030].path.replace('forms/', '');
    var subp30Filename = formsConfig[subp_030].name;
    var subp35Filepath = formsConfig[subp_035].path.replace('forms/', '');
    var subp35Filename = formsConfig[subp_035].name;
    var subp40Filepath = formsConfig[subp_040].path.replace('forms/', '');
    var subp40Filename = formsConfig[subp_040].name;
    var subp45Filepath = formsConfig[subp_045].path.replace('forms/', '');
    var subp45Filename = formsConfig[subp_045].name;
    var mc25Filepath = formsConfig[mc_025].path.replace('forms/', '');
    var mc25Filename = formsConfig[mc_025].name;

    if (servee.order_settings_info !== undefined && !isMc25 && newpath !== subp30Filepath) {
        if (newpath === subp35Filepath) {
            if (parseInt(servee.order_settings_info.records.characters_size) > mcSubFormWordCount035_other_records) {
                fillForm(folderLocationUrl + mc25Filepath, servee, true, servee.order_settings_info.records.value, "3", formDetails);
            }
            if (parseInt(servee.order_settings_info.records_parties.characters_size) > mcSubFormWordCount035_other_attorney_details) {
                fillForm(folderLocationUrl + mc25Filepath, servee, true, servee.order_settings_info.records_parties.value, "4", formDetails);
            }
            if (parseInt(servee.order_settings_info.other_term_details.characters_size) > mcSubFormWordCount035_other_terms) {
                fillForm(folderLocationUrl + mc25Filepath, servee, true, servee.order_settings_info.other_term_details.value, "6", formDetails);
            }
        }

        if (newpath === subp40Filepath) {
            if (parseInt(servee.order_settings_info.witness_records.characters_size) > mcSubFormWordCount040_matters) {
                fillForm(folderLocationUrl + mc25Filepath, servee, true, servee.order_settings_info.witness_records.value, "2", formDetails);
            }
            if (parseInt(servee.order_settings_info.records_attorneys_parties.characters_size) > mcSubFormWordCount040_attorney_details) {
                fillForm(folderLocationUrl + mc25Filepath, servee, true, servee.order_settings_info.records_attorneys_parties.value, "3", formDetails);
            }
            if (parseInt(servee.order_settings_info.other_term_provision_details.characters_size) > mcSubFormWordCount040_other_terms) {
                fillForm(folderLocationUrl + mc25Filepath, servee, true, servee.order_settings_info.other_term_provision_details.value, "4", formDetails);
            }
        }

        if (newpath === subp45Filepath) {

            if (parseInt(servee.order_settings_info.electronically_stored.characters_size) > mcSubFormWordCount045_info_docs) {
                fillForm(folderLocationUrl + mc25Filepath, servee, true, servee.order_settings_info.electronically_stored.value, "3", formDetails);
            }
            if (parseInt(servee.order_settings_info.other_entity.characters_size) > mcSubFormWordCount045_business_details) {
                fillForm(folderLocationUrl + mc25Filepath, servee, true, servee.order_settings_info.other_entity.value, "4", formDetails);
            }
            if (parseInt(servee.order_settings_info.other_party_attornies.characters_size) > mcSubFormWordCount045_attorney_details) {
                fillForm(folderLocationUrl + mc25Filepath, servee, true, servee.order_settings_info.other_party_attornies.value, "5", formDetails);
            }
            if (parseInt(servee.order_settings_info.other_terms_specify.characters_size) > mcSubFormWordCount045_other_terms) {
                fillForm(folderLocationUrl + mc25Filepath, servee, true, servee.order_settings_info.other_terms_specify.value, "6", formDetails);
            }
        }

    }

    var serveeAddress = cleanDataArray(servee.servee_info.address);
    var serveeCity = cleanDataArray(servee.servee_info.city);
    var orderAttorneyAddress = formDetails.order_attorney_address;
    var attorneyStateCode = formDetails.attorney_state_code;
    var attorneyStreetAddress = orderAttorneyAddress ? orderAttorneyAddress.address : '';
    var attorneyCityStateZip = orderAttorneyAddress ? ( orderAttorneyAddress.city + ' ' + attorneyStateCode + ' ' + orderAttorneyAddress.zip) : '';

    // SUBP_045
    var stored_info_docs = (servee.order_settings_info.electronically_stored && parseInt(servee.order_settings_info.electronically_stored.characters_size) > parseInt(mcSubFormWordCount045_info_docs)) ? 'See Attachment 3' : (servee.order_settings_info.electronically_stored ? servee.order_settings_info.electronically_stored.value : null);
    var business_details = (servee.order_settings_info.other_entity && parseInt(servee.order_settings_info.other_entity.characters_size) > parseInt(mcSubFormWordCount045_business_details)) ? 'See Attachment 4' : (servee.order_settings_info.other_entity ? servee.order_settings_info.other_entity.value : null);
    var attorney_details = (servee.order_settings_info.other_party_attornies && parseInt(servee.order_settings_info.other_party_attornies.characters_size) > parseInt(mcSubFormWordCount045_attorney_details)) ? 'See Attachment 5' : (servee.order_settings_info.other_party_attornies ? servee.order_settings_info.other_party_attornies.value : null);
    var other_terms_specification45 = (servee.order_settings_info.other_terms_specify && parseInt(servee.order_settings_info.other_terms_specify.characters_size) > parseInt(mcSubFormWordCount045_other_terms)) ? 'See Attachment 6' : (servee.order_settings_info.other_terms_specify ? servee.order_settings_info.other_terms_specify.value : null);

    var continue045_attachment_3_check = servee.order_settings_info.electronically_stored && parseInt(servee.order_settings_info.electronically_stored.characters_size) > parseInt(mcSubFormWordCount045_info_docs) ? 'check' : null;
    var continue045_attachment_4_check = servee.order_settings_info.other_entity && parseInt(servee.order_settings_info.other_entity.characters_size) > parseInt(mcSubFormWordCount045_business_details) ? 'check' : null;
    var continue045_attachment_5_check = servee.order_settings_info.other_party_attornies && parseInt(servee.order_settings_info.other_party_attornies.characters_size) > parseInt(mcSubFormWordCount045_attorney_details) ? 'check' : null;
    var continue045_attachment_6_check = servee.order_settings_info.other_terms_specify && parseInt(servee.order_settings_info.other_terms_specify.characters_size) > parseInt(mcSubFormWordCount045_other_terms) ? 'check' : null;

    // SUBP_040
    var matters = (servee.order_settings_info.witness_records && parseInt(servee.order_settings_info.witness_records.characters_size) > parseInt(mcSubFormWordCount040_matters)) ? 'See Attachment 2' : (servee.order_settings_info.witness_records ? servee.order_settings_info.witness_records.value : null);
    var attorney_name_address_tel_partyname = (servee.order_settings_info.records_attorneys_parties && parseInt(servee.order_settings_info.records_attorneys_parties.characters_size) > parseInt(mcSubFormWordCount040_attorney_details)) ? 'See Attachment 3' : (servee.order_settings_info.records_attorneys_parties ? servee.order_settings_info.records_attorneys_parties.value : null);
    var other_terms_specification = (servee.order_settings_info.other_term_provision_details && parseInt(servee.order_settings_info.other_term_provision_details.characters_size) > parseInt(mcSubFormWordCount040_other_terms)) ? 'See Attachment 4' : (servee.order_settings_info.other_term_provision_details ? servee.order_settings_info.other_term_provision_details.value : null);

    var continue040_attachment_2 = (servee.order_settings_info.witness_records && parseInt(servee.order_settings_info.witness_records.characters_size)) > parseInt(mcSubFormWordCount040_matters) ? 'check' : null;
    var continue040_attachment_3 = (servee.order_settings_info.records_attorneys_parties && parseInt(servee.order_settings_info.records_attorneys_parties?.characters_size)) > parseInt(mcSubFormWordCount040_attorney_details) ? 'check' : null;
    var continued040_attachment_4 = (servee.order_settings_info.other_term_provision_details && parseInt(servee.order_settings_info.other_term_provision_details.characters_size)) > parseInt(mcSubFormWordCount040_other_terms) ? 'check' : null;

    // SUBP_035
    var records_forms_described = (servee.order_settings_info.records && parseInt(servee.order_settings_info.records.characters_size) > parseInt(mcSubFormWordCount035_other_records)) ? 'See Attachment 3' : (servee.order_settings_info.records ? servee.order_settings_info.records.value : null);
    var representing_attorney_of_record = (servee.order_settings_info.records_parties && parseInt(servee.order_settings_info.records_parties.characters_size) > parseInt(mcSubFormWordCount035_other_attorney_details)) ? 'See Attachment 4' : (servee.order_settings_info.records_parties ? servee.order_settings_info.records_parties.value : null);
    var other_foreign_subpoena_terms_provisions = (servee.order_settings_info.other_term_details && parseInt(servee.order_settings_info.other_term_details.characters_size) > parseInt(mcSubFormWordCount035_other_terms)) ? 'See Attachment 6' : (servee.order_settings_info.other_term_details ? servee.order_settings_info.other_term_details.value : null);
    
    var records_forms_described_continued035_check = servee.order_settings_info.records && parseInt(servee.order_settings_info.records.characters_size) > parseInt(mcSubFormWordCount035_other_records) ? 'check' : null;
    var representing_attorney_of_record_continued035_check = servee.order_settings_info.records_parties && parseInt(servee.order_settings_info.records_parties.characters_size) > parseInt(mcSubFormWordCount035_other_attorney_details) ? 'check' : null;
    var checkbox_contine_other_foreign_subpoena_terms_provisions035_check = servee.order_settings_info.other_term_details && parseInt(servee.order_settings_info.other_term_details.characters_size) > parseInt(mcSubFormWordCount035_other_terms) ? 'check' : null;
    
    var foreign_court_city_state =  servee.non_ca_court_city + ' ' + servee.non_ca_court_state + ' ' + servee.non_ca_court_zipcode;
    
    var depositionDateFormat = '';
    var depositionDate = formDetails.order_setting[0].deposition_date;
    if(depositionDate){
        var dateParts = depositionDate.split('-');
        depositionDateFormat = `${dateParts[1]}-${dateParts[2]}-${dateParts[0]}`;
    }

    var deposition035Date = servee.order_settings_info.copy_address ? servee.order_settings_info.copy_address.deposition_date : '';
    if(deposition035Date){
        var deposition035DateParts = deposition035Date.split('-');
        deposition035Date = `${deposition035DateParts[1]}-${deposition035DateParts[2]}-${deposition035DateParts[0]}`;
    }

    var form_data = {

        [subp35Filename]: {
            'attorney_name': {
                'type': 'PDFTextField',
                'data': servee.case_info.attorney
            },
            'state_bar_number': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.b_id
            },
            'firm_name': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.firm_name
            },
            'address_1': {
                'type': 'PDFTextField',
                'data': attorneyStreetAddress
            },
            'address_2': {
                'type': 'PDFTextField',
                'data': attorneyCityStateZip
            },
            'phone_number': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.phone
            },
            'optional_fax_number': {
                'type': 'PDFTextField',
                'data': ""
            },
            'email_address': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.email
            },
            'attorney_for_plaintiff_defendant': {
                'type': 'PDFTextField',
                'data': servee.attorney_for
            },

            'county_name': {
                'type': 'PDFTextField',
                'data': servee.ca_court.county_name
            },
            'ca_court_street_address_1': {
                'type': 'PDFTextField',
                'data': servee.ca_court.address
            },
            'ca_court_street_address_2': {
                'type': 'PDFTextField',
                'data': servee.ca_court.address
            },
            'ca_court_city_state_zip_code': {
                'type': 'PDFTextField',
                'data': servee.ca_court.city + ' ' + servee.ca_court.state + ' ' + servee.ca_court.zip_code
            },
            'ca_court_branch_name': {
                'type': 'PDFTextField',
                'data': servee.ca_court.courthouse_name
            },

            'foreign_court_name': {
                'type': 'PDFTextField',
                'data': servee.non_ca_court.court_name
            },
            'foreign_court_address_1': {
                'type': 'PDFTextField',
                'data': servee.non_ca_court_address
            },
            'foreign_court_address_2': {
                'type': 'PDFTextField',
                'data': servee.non_ca_court_address
            },
            'foreign_court_city_state_and_zip': {
                'type': 'PDFTextField',
                'data': foreign_court_city_state
            },
            'foreign_court_country': {
                'type': 'PDFTextField',
                'data': servee.country
            },


            'plaintiff_s_name_s_1': {
                'type': 'PDFTextField',
                'data': servee.plaintiff_name
            },
            'defendant_s_name_s_1': {
                'type': 'PDFTextField',
                'data': servee.defendant_name
            },
            'ca_court_case_number': {
                'type': 'PDFTextField',
                'data': ''
            },
            'foreign_state_case_number_1': {
                'type': 'PDFTextField',
                'data': servee.case_info.case_no
            },
            'deponent_name_address_phone_number_if_known': {
                'type': 'PDFTextField',
                'data': (servee.servee_info.p_t_serve ? servee.servee_info.p_t_serve + ', ' : '') + serveeAddress + (servee.servee_info.phone_number ? + ', ' + servee.servee_info.phone_number : '')
            },



            'name_of_deposition_officer': {
                'type': 'PDFTextField',
                'data': servee.order_settings_info.copy_address ? servee.order_settings_info.copy_address.deposition_officer : ''
            },
            'deposition_date': {
                'type': 'PDFTextField',
                'data': deposition035Date
            },
            'deposition_time': {
                'type': 'PDFTextField',
                'data': servee.order_settings_info.copy_address ? servee.order_settings_info.copy_address.deposition_time : ''
            },
            'deposition_address': {
                'type': 'PDFTextField',
                'data': servee.order_settings_info.copy_address ? servee.order_settings_info.copy_address.deposition_address : ''
            },


            'copy_mailed': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.copy_address?.value === 'yes' ? 'check' : null
            },
            'copy_delivered': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.copy_business?.value === 'yes' ? 'check' : null
            },
            'allow_copying': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.original_business?.value === 'yes' ? 'check' : null
            },

            'records_forms_described': {
                'type': 'PDFTextField',
                'data': records_forms_described
            },

            'records_forms_described_continued': {
                'type': 'PDFCheckBox',
                'data': records_forms_described_continued035_check
            },

            'representing_attorney_of_record': {
                'type': 'PDFTextField',
                'data': representing_attorney_of_record
            },
            'representing_attorney_of_record_continued': {
                'type': 'PDFCheckBox',
                'data': representing_attorney_of_record_continued035_check
            },


            'plaintiff_s_name_s_2': {
                'type': 'PDFTextField',
                'data': servee.plaintiff_name
            },
            'defendant_s_name_s_2': {
                'type': 'PDFTextField',
                'data': servee.defendant_name
            },
            'foreign_state_case_number_2': {
                'type': 'PDFTextField',
                'data': servee.case_info.case_no
            },

            'checkbox_other_foreign_subpoena_terms_provisions': {
                'type': 'PDFCheckBox',
                'data': "checks"
            },
            'other_foreign_subpoena_terms_provisions': {
                'type': 'PDFTextField',
                'data': other_foreign_subpoena_terms_provisions
            },

            'checkbox_contine_other_foreign_subpoena_terms_provisions': {
                'type': 'PDFCheckBox',
                'data': checkbox_contine_other_foreign_subpoena_terms_provisions035_check
            },
            'signature_date': {
                'type': 'PDFTextField',
                'data': ''
            },
            'issueing_officer_clerk': {
                'type': 'PDFTextField',
                'data': ""
            },
            'issueing_officer_title': {
                'type': 'PDFTextField',
                'data': ""
            },
        },

        [subp30Filename]: {

            'attorney_name': {
                'type': 'PDFTextField',
                'data': servee.case_info.attorney
            },
            'state_bar_number': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.b_id
            },
            'firm_name': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.firm_name
            },
            'address_1': {
                'type': 'PDFTextField',
                'data': attorneyStreetAddress
            },
            'address_2': {
                'type': 'PDFTextField',
                'data': attorneyCityStateZip
            },
            'phone_number': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.phone
            },
            'optional_fax_number': {
                'type': 'PDFTextField',
                'data': ""
            },
            'email_address': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.email
            },
            'attorney_for_plaintiff_defendant': {
                'type': 'PDFTextField',
                'data': servee.attorney_for
            },
            'court_for_county': {
                'type': 'PDFTextField',
                'data': ''
            },
            'county_name': {
                'type': 'PDFTextField',
                'data': servee.ca_court.county_name
            },
            'ca_court_street_address_1': {
                'type': 'PDFTextField',
                'data': servee.ca_court.address
            },
            'ca_court_street_address_2': {
                'type': 'PDFTextField',
                'data': servee.ca_court.address
            },
            'ca_court_city_state': {
                'type': 'PDFTextField',
                'data': servee.ca_court.city + ' ' + servee.ca_court.state + ' ' + servee.ca_court.zip_code
            },
            'ca_court_branch_name': {
                'type': 'PDFTextField',
                'data': servee.ca_court.courthouse_name
            },
            'foreign_court_name': {
                'type': 'PDFTextField',
                'data': servee.non_ca_court.court_name
            },
            'foreign_court_address_1': {
                'type': 'PDFTextField',
                'data': servee.non_ca_court_address
            },
            'foreign_court_address_2': {
                'type': 'PDFTextField',
                'data': servee.non_ca_court_address
            },
            'foreign_court_city_state': {
                'type': 'PDFTextField',
                'data': foreign_court_city_state
            },
            'foreign_court_country': {
                'type': 'PDFTextField',
                'data': servee.country
            },

            'plaintiff_s_name_s': {
                'type': 'PDFTextField',
                'data': servee.plaintiff_name
            },
            'defendant_s_name_s': {
                'type': 'PDFTextField',
                'data': servee.defendant_name
            },
            'ca_court_case_number': {
                'type': 'PDFTextField',
                'data': ''
            },
            'foreign_state_case_number': {
                'type': 'PDFTextField',
                'data': servee.case_info.case_no
            },

            'applicant_name': {
                'type': 'PDFTextField',
                'data': formDetails.applicant_name
            },


            'checkbox_plantiff': {
                'type': 'PDFCheckBox',
                'data': (formDetails.attorney_for == 'plaintiff') ? 'check' : ''
            },
            'checkbox_petitioner': {
                'type': 'PDFCheckBox',
                'data': (formDetails.attorney_for == 'petitioner') ? 'check' : ''
            },
            'checkbox_defendant': {
                'type': 'PDFCheckBox',
                'data': (formDetails.attorney_for == 'defendant') ? 'check' : ''
            },
            'checkbox_respondent': {
                'type': 'PDFCheckBox',
                'data': (formDetails.attorney_for == 'respondent') ? 'check' : ''
            },
            'checkbox_other': {
                'type': 'PDFCheckBox',
                'data': (formDetails.attorney_for == 'others') ? 'check' : ''
            },

            'other_applicant_type': {
                'type': 'PDFTextField',
                'data': (formDetails.attorney_for == 'others') ? formDetails.other_applicant_type : ''
            },
            'name_of_deponent_or_person_being_subpoenaed': {
                'type': 'PDFTextField',
                'data': servee.servee_info.p_t_serve
            },
            'address_of_deponent_or_person_being_subpoenaed': {
                'type': 'PDFTextField',
                'data': JSON.parse(servee.servee_info.address)[0]
            },
            'checkbox_original_attachment': {
                'type': 'PDFCheckBox',
                'data': servee.servee_info.court_document_status == 'original' ? 'check' : ''
            },
            'checkbox_true_copy_attachment': {
                'type': 'PDFCheckBox',
                'data': servee.servee_info.court_document_status == 'copy' ? 'check' : ''
            },
            'chcekbox_attend_give_testimony_at_a_deposition': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.give_testimony?.value === 'yes' ? 'check' : null
            },
            'check_box_produce_and_permit_inspection_and_copying_of_materials': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.copy_material?.value === 'yes' ? 'check' : null
            },
            'checkbox_permit_to_inspect_premises_check': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.inspect_premises?.value === 'yes' ? 'check' : null
            },
            'signed_date_es_date': {
                'type': 'PDFTextField',
                'data': new Date().toLocaleDateString('en-US')
            },
            'attorney_signature_name': {
                'type': 'PDFTextField',
                'data': servee.case_info.attorney
            },
            'signature4_es_signer_signature': {
                'type': 'PDFTextField',
                'data': ''
            },

        },

        [subp40Filename]: {
            'attorney_name': {
                'type': 'PDFTextField',
                'data': servee.case_info.attorney
            },

            'state_bar_number': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.b_id
            },
            'firm_name': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.firm_name
            },
            'address_1': {
                'type': 'PDFTextField',
                'data': attorneyStreetAddress
            },
            'address_2': {
                'type': 'PDFTextField',
                'data': attorneyCityStateZip
            },
            'telephone_number': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.phone
            },
            'fax_number': {
                'type': 'PDFTextField',
                'data': ''
            },
            'email_address': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.email
            },
            'attorney_for_name': {
                'type': 'PDFTextField',
                'data': servee.case_info.attorney
            },
            'court_for_country': {
                'type': 'PDFTextField',
                'data': formDetails.ca_court.courthouse_name
            },
            'superior_court_county': {
                'type': 'PDFTextField',
                'data': servee.ca_court.county_name
            },
            'street_address': {
                'type': 'PDFTextField',
                'data': servee.ca_court.address
            },
            'mailing_address': {
                'type': 'PDFTextField',
                'data': servee.ca_court.address
            },
            'city_and_zipcode': {
                'type': 'PDFTextField',
                'data': servee.ca_court.city + ', ' + servee.ca_court.zip_code
            },
            'branch_name': {
                'type': 'PDFTextField',
                'data': servee.ca_court.county_name
            },
            'court_name': {
                'type': 'PDFTextField',
                'data': servee.non_ca_court.court_name
            },
            'street_address_1': {
                'type': 'PDFTextField',
                'data': servee.non_ca_court.address
            },
            'mailing_address_1': {
                'type': 'PDFTextField',
                'data': servee.non_ca_court.address
            },
            'city_state_zipcode': {
                'type': 'PDFTextField',
                'data': servee.non_ca_court_state + ' ' + servee.non_ca_court_zipcode + ' ' + servee.country
            },
            'country': {
                'type': 'PDFTextField',
                'data': servee.country
            },
            'plaintiff_petitioner': {
                'type': 'PDFTextField',
                'data': servee.plaintiff_name
            },
            'defendant_respondent': {
                'type': 'PDFTextField',
                'data': servee.defendant_name
            },
            'ca_case_number': {
                'type': 'PDFTextField',
                'data': ''
            },
            'non_ca_case_number': {
                'type': 'PDFTextField',
                'data': servee.case_info.case_no
            },
            'deponent_name_address_telephone': {
                'type': 'PDFTextField',
                'data': (servee.servee_info.p_t_serve ? servee.servee_info.p_t_serve + ', ' : '') + serveeAddress + (servee.servee_info.phone_number ? + ', ' + servee.servee_info.phone_number : '')
            },
            'date': {
                'type': 'PDFTextField',
                'data': depositionDateFormat
            },
            'time': {
                'type': 'PDFTextField',
                'data': formDetails.order_setting[0].deposition_time
            },
            'address': {
                'type': 'PDFTextField',
                'data': formDetails.order_setting[0].deposition_address
            },

            'not_a_natural_person': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.non_natural_person?.value === 'yes' ? 'check' : null
            },
            'recorded_stenographically': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.instant_display?.value === 'yes' ? 'check' : null
            },
            'audio_tape': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.audio_tape?.value === 'yes' ? 'check' : null
            },
            'video_tape': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.video_tape?.value === 'yes' ? 'check' : null
            },
            'witness': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.witness?.value === 'yes' ? 'check' : null
            },
            'matters': {
                'type': 'PDFTextField',
                'data': matters
            },
            'continue_attachment_2': {
                'type': 'PDFCheckBox',
                'data': continue040_attachment_2
            },
            'attorney_name_address_tel_partyname': {
                'type': 'PDFTextField',
                'data': attorney_name_address_tel_partyname
            },
            'continue_attachment_3': {
                'type': 'PDFCheckBox',
                'data': continue040_attachment_3
            },
            'plaintiff_name_2': {
                'type': 'PDFTextField',
                'data': servee.plaintiff_name
            },
            'defendant_name_2': {
                'type': 'PDFTextField',
                'data': servee.defendant_name
            },
            'non_ca_case_number_2': {
                'type': 'PDFTextField',
                'data': ''
            },
            'out_of_state_subpoena_terms': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.other_subpoena?.value === 'yes' ? 'check' : null
            },
            'other_terms_specification': {
                'type': 'PDFTextField',
                'data': other_terms_specification
            },
            'continued_attachment_4': {
                'type': 'PDFCheckBox',
                'data': continued040_attachment_4
            },
            'date_issued': {
                'type': 'PDFTextField',
                'data': ''
            },
            'print_name': {
                'type': 'PDFTextField',
                'data': ''
            },
            'title': {
                'type': 'PDFTextField',
                'data': ''
            },

        },

        [subp45Filename]: {
            'attorney_name': {
                'type': 'PDFTextField',
                'data': servee.case_info.attorney
            },
            'state_bar_number': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.b_id
            },
            'firm_name': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.firm_name
            },
            'address_1': {
                'type': 'PDFTextField',
                'data': attorneyStreetAddress
            },
            'address_2': {
                'type': 'PDFTextField',
                'data': attorneyCityStateZip
            },
            'phone_number': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.phone
            },
            'optional_fax_number': {
                'type': 'PDFTextField',
                'data': ''
            },
            'email_address': {
                'type': 'PDFTextField',
                'data': formDetails.attorney.attorney_info.email
            },
            'attorney_for_plaintiff_defendant': {
                'type': 'PDFTextField',
                'data': servee.attorney_for
            },
            'court_for_county': {
                'type': 'PDFTextField',
                'data': ''
            },
            'county_name': {
                'type': 'PDFTextField',
                'data': servee.ca_court.county_name
            },
            'court_for_county': {
                'type': 'PDFTextField',
                'data': formDetails.ca_court.courthouse_name
            },
            'ca_court_street_address_1': {
                'type': 'PDFTextField',
                'data': servee.ca_court.address
            },
            'ca_court_street_address_2': {
                'type': 'PDFTextField',
                'data': servee.ca_court.address
            },
            'ca_court_city_state_zip_code': {
                'type': 'PDFTextField',
                'data': servee.ca_court.city + ' ' + servee.ca_court.state + ' ' + servee.ca_court.zip_code
            },
            'ca_court_branch_name': {
                'type': 'PDFTextField',
                'data': servee.ca_court.courthouse_name
            },
            'foreign_court_name': {
                'type': 'PDFTextField',
                'data': servee.non_ca_court.court_name
            },
            'foreign_court_address_1': {
                'type': 'PDFTextField',
                'data': servee.non_ca_court_address
            },
            'foreign_court_address_2': {
                'type': 'PDFTextField',
                'data': servee.non_ca_court_address
            },
            'foreign_court_city_state_and_zip': {
                'type': 'PDFTextField',
                'data': foreign_court_city_state
            },
            'foreign_court_country': {
                'type': 'PDFTextField',
                'data': servee.country
            },
            'plaintiff_s_name_s_1': {
                'type': 'PDFTextField',
                'data': servee.plaintiff_name
            },
            'defendant_s_name_s_1': {
                'type': 'PDFTextField',
                'data': servee.defendant_name
            },
            'ca_case_number': {
                'type': 'PDFTextField',
                'data': ''
            },
            'non_ca_case_number': {
                'type': 'PDFTextField',
                'data': servee.case_info.case_no
            },
            'deponent_name_address_telephone': {
                'type': 'PDFTextField',
                'data': (servee.servee_info.p_t_serve ? servee.servee_info.p_t_serve + ', ' : '') + serveeAddress + (servee.servee_info.phone_number ? + ', ' + servee.servee_info.phone_number : '')
            },
            'date': {
                'type': 'PDFTextField',
                'data': depositionDateFormat
            },
            'time': {
                'type': 'PDFTextField',
                'data': formDetails.order_setting[0].deposition_time
            },
            'address': {
                'type': 'PDFTextField',
                'data': formDetails.order_setting[0].deposition_address
            },
            'not_a_natural_person': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.non_natural_persons?.value === 'yes' ? 'check' : null
            },
            'stored_information': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.store_information?.value === 'yes' ? 'check' : null
            },
            'instant_visual': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.instant_visuals?.value === 'yes' ? 'check' : null
            },
            'audio_tape': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.audio_tapes?.value === 'yes' ? 'check' : null
            },
            'video_tape': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.video_tapes?.value === 'yes' ? 'check' : null
            },
            'stored_info_docs': {
                'type': 'PDFTextField',
                'data': stored_info_docs
            },
            'continue_attachment_3': {
                'type': 'PDFCheckBox',
                'data': continue045_attachment_3_check
            },
            'business_details': {
                'type': 'PDFTextField',
                'data': business_details
            },
            'continue_attachment_4': {
                'type': 'PDFCheckBox',
                'data': continue045_attachment_4_check
            },
            'attorney_details': {
                'type': 'PDFTextField',
                'data': attorney_details
            },
            'continue_attachment_5': {
                'type': 'PDFCheckBox',
                'data': continue045_attachment_5_check 
            },
            'plaintiff_petitioner_2_1': {
                'type': 'PDFTextField',
                'data': servee.plaintiff_name
            },
            'defendant_respondent_2_1': {
                'type': 'PDFTextField',
                'data': servee.defendant_name
            },
            'case_number': {
                'type': 'PDFTextField',
                'data': servee.case_info.case_no
            },
            'out_of_state_subpoena_terms': {
                'type': 'PDFCheckBox',
                'data': servee.order_settings_info.other_terms_specify && servee.order_settings_info.other_terms_specify.words_size < mcSubFormWordCount ? servee.order_settings_info.other_terms_specify.value : null
            },
            'other_terms_specification': {
                'type': 'PDFTextField',
                'data': other_terms_specification45
            },
            'continue_attachment_6': {
                'type': 'PDFCheckBox',
                'data': continue045_attachment_6_check
            },
            'date_issued': {
                'type': 'PDFTextField',
                'data': ''
            },
            'print_name': {
                'type': 'PDFTextField',
                'data': ''
            },
            'title': {
                'type': 'PDFTextField',
                'data': ''
            },
        },

        [mc25Filename]: {
            'short_title': {
                'type': 'PDFTextField',
                'data': servee.case_info.case_title
            },
            'case_number': {
                'type': 'PDFTextField',
                'data': servee.case_info.case_no
            },
            'attachment_number': {
                'type': 'PDFTextField',
                'data': attachment
            },
            'form_data': {
                'type': 'PDFTextField',
                'data': mc25Text
            },
            'page_number': {
                'type': 'PDFTextField',
                'data': ''
            },
            'total_page': {
                'type': 'PDFTextField',
                'data': ''
            }
        }

    }

    return form_data
}



var downloadBlob, downloadURL;

downloadBlob = function (data, fileName, mimeType) {
    var blob, url;
    blob = new Blob([data], {
        type: mimeType
    });
    url = window.URL.createObjectURL(blob);
    downloadURL(url, fileName);
    setTimeout(function () {
        return window.URL.revokeObjectURL(url);
    }, 1000);
};

downloadURL = function (data, fileName) {
};


function cleanDataArray(data) {

    // Parse the string as JSON to get it into array format
    let parsedData = JSON.parse(data);
    return parsedData[0];
}


async function fillForm(path, servee, isMc25 = false, mc25Text = null, attachment = null, formDetails = null) {
    try {
        const charLimit = 6172;
        let mc25Parts = [];

        if (isMc25 && mc25Text) {
            for (let i = 0; i < mc25Text.length; i += charLimit) {
                const part = mc25Text.substring(i, i + charLimit);
                mc25Parts.push(part);
            }
        } else if (mc25Text) {
            mc25Parts.push(mc25Text);
        }
        const formUrl = path;
        var baseUrl = window.location.origin + '/';
        var newpath = formUrl.replace(baseUrl + 'forms/', "");

        var form_data = await update_variables(servee, isMc25, newpath, mc25Parts[0], attachment, formDetails);

        const formPdfBytes = await fetch(formUrl).then(res => res.arrayBuffer());
        const pdfDoc = await PDFLib.PDFDocument.load(formPdfBytes, {
            ignoreEncryption: true
        });
        const form = pdfDoc.getForm();

        for (const [fieldname, datadict] of Object.entries(form_data[newpath])) {
            var field = form.getField(fieldname);
            if (datadict !== undefined) {
                switch (datadict['type']) {
                    case 'PDFTextField':
                        try {
                            field.setText(datadict['data']);
                        } catch {
                            field.setText("");
                        }
                        break;
                    case 'PDFCheckBox':
                        if (datadict['data'] == "check") {
                            field.check();
                        } else {
                            field.uncheck();
                        }
                        break;
                }
            }
        }

        if (isMc25) {
            try {
                form.getField("page_number").setText("1");
            } catch {}
            try {
                form.getField("total_page").setText(String(mc25Parts.length));
            } catch {}
        }

        if ('forms/' + newpath == formsConfig[subp_030].path && imagePath && signatureData && signatureType) {

            const page = pdfDoc.getPage(0); // Assuming you want to modify the first page
            var x;
            var y;
            var width;
            var height;

            if (signatureType == 'manual') {
                x = 400;
                y = 110;
                width = 90;
                height = 30;                
            } else {
                x = 300;
                y = 100;
                width = 300;
                height = 100;
            }

            // Load the image
            const imageBytes = signatureData;
            const image = await pdfDoc.embedPng(imageBytes);

            // Draw the image on the page
            page.drawImage(image, {
                x,
                y,
                width,
                height,
            });
        }

        if (mc25Parts.length > 1) {
            for (let i = 1; i < mc25Parts.length; i++) {
                const currentText = mc25Parts[i];
                const newFormPdf = await PDFLib.PDFDocument.load(formPdfBytes, { ignoreEncryption: true });
                const newForm = newFormPdf.getForm();
                const newPage = newFormPdf.getPage(0);
                const newFormData = await update_variables(servee, isMc25, newpath, currentText, attachment, formDetails);
                for (const [fieldname, datadict] of Object.entries(newFormData[newpath])) {
                    const field = newForm.getField(fieldname);
                    if (datadict !== undefined) {
                        switch (datadict['type']) {
                        case 'PDFTextField':
                            try {
                            field.setText(datadict['data']);
                            } catch {
                            field.setText("");
                            }
                            break;
                        case 'PDFCheckBox':
                            datadict['data'] === "check" ? field.check() : field.uncheck();
                            break;
                        }
                    }
                }

                if (isMc25) {
                    try {
                        newForm.getField("page_number").setText(String(i + 1));
                    } catch { }
                    try {
                        newForm.getField("total_page").setText(String(mc25Parts.length));
                    } catch { }
                }
                newForm.flatten();
                const [clonedPage] = await pdfDoc.copyPages(newFormPdf, [0]);
                pdfDoc.addPage(clonedPage);
            }
        }
        // Serialize the PDF and download it
        const pdfBytes = await pdfDoc.save();

        const formData = new FormData();
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        formData.append('pdf', new Blob([pdfBytes], { type: 'application/pdf' }), 'filled_form.pdf');
        formData.append('newpath', newpath);
        formData.append('attachment_no', attachment);
        formData.append('_token', csrfToken);
        formData.append('servee', JSON.stringify(servee));

        // Return a Promise that resolves when the AJAX call is complete
        return new Promise((resolve, reject) => {
            $.ajax({
                url: '/save-pdf',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    resolve(response);
                },
                error: function (error) {
                    toastr.error('Failed to save PDF.');
                    reject(error);
                }
            });
        });
    } catch (error) {
        toastr.error("Error in fillForm:", error);
        throw error; // This will reject the promise if an error occurs
    }
}



$(document).ready(function () {
    // Get the current URL
    var currentUrl = window.location.href;

    var modal = document.getElementById("signatureModal");

    var signaturePadElement = document.getElementById('signature-pad');

    if (signaturePadElement) {
        var signaturePad = new SignaturePad(signaturePadElement);

        $('#input_subpoena_signature_Field').click(function () {
            $('#signatureModal').modal('show');
        });

        $('#input_field_agent_signature_Field').click(function () {
            $('#signatureModal').modal('show');
            $('#addFieldAgentModal').modal('hide');
        });

        $('#save').click(function () {
            signatureData = signaturePad.toDataURL();
            $("#base64Image").attr("src", signatureData);
            let _token = $("input[name=_token]").val();
            $.ajax({
                url: "/saveSignature",
                method: 'POST',
                data: {
                    _token: _token,
                    image: signatureData
                },
                success: function (response) {
                    signatureType = response.type;
                    $('#imagepath').val(response.imgName);
                    imagePath = response.imagePath;
                    $('#signatureModal').modal('hide');
                },
                error: function (error) {
                }
            });

            $('#signatureModal').modal('hide');
        });

        $('#save_field_agent_signature').click(function () {
            signatureData = signaturePad.toDataURL();
            $("#base64Image").attr("src", signatureData);
            let _token = $("input[name=_token]").val();

            $('#signatureModal').modal('hide');
            $.ajax({
                url: "/saveSignature",
                method: 'POST',
                data: {
                    _token: _token,
                    image: signatureData
                },
                success: function (response) {
                    signatureType = response.type;
                    $('#imagepath').val(response.imgName);
                    imagePath = response.imagePath;
                    $('#addFieldAgentModal').modal('show');
                },
                error: function (error) {
                    $('#addFieldAgentModal').modal('show');
                }
            });

        });

        $('#clear').click(function () {
            signaturePad.clear();
        });
    }

    window.onclick = function (event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    };



    var automodal = document.getElementById("autosignatureModal");
    $('#input_subpoena_auto_signature_Field').click(function () {
        $('#autosignatureModal').modal('show');
    });
    $('#input_field_agent_auto_signature_Field').click(function () {
        $('#autosignatureModal').modal('show');
        $('#addFieldAgentModal').modal('hide');
    });

    $('#autosign').submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: "/auto_generate_sig",
            method: 'POST',
            data: $(this).serialize(),
            success: function (response) {
                signatureType = response.type;
                signatureData = response.signatureData;
                $("#autobase64Image").attr("src", response.imagePath);
                $('#autoimagepath').val(response.imgName);
                imagePath = response.imagePath;
                $('#autosignatureModal').modal('hide');
            },
            error: function (error) {
            }
        });

        $('#autosignatureModal').modal('hide');
    });

    $('#autosign_field_agent').submit(function (e) {
        e.preventDefault();

        $('#autosignatureModal').modal('hide');
        $.ajax({
            url: "/auto_generate_sig",
            method: 'POST',
            data: $(this).serialize(),
            success: function (response) {
                signatureType = response.type;
                signatureData = response.signatureData;
                $("#autobase64Image").attr("src", response.imagePath);
                $('#autoimagepath').val(response.imgName);
                imagePath = response.imagePath;
                $('#addFieldAgentModal').modal('show');
            },
            error: function (error) {
                $('#addFieldAgentModal').modal('show');
            }
        });

    });

    window.onclick = function (event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    };

    // Check if the URL contains the string 'e-recording-order'
    if (currentUrl.indexOf('e-recording-order') !== -1) {
        getDocument();
    }


    $('.special_instruction_copy').on('click', function (event) {
        event.preventDefault();

        // Get the special instructions text
        var textToCopy = $('#special_instructions').text().trim();

        // Create a temporary input to copy the text from
        var tempInput = $('<input>');
        $('body').append(tempInput);
        tempInput.val(textToCopy).select();

        // Copy the text to clipboard
        document.execCommand("copy");

        // Remove the temporary input
        tempInput.remove();

        // Optionally, display a message or feedback to the user
        toastr.success('Special Instructions copied!');
    });

    // Listen for clicks on radio buttons with the class 'subpoena_pdf_form'
    $(document).on('click', '.subpoena_pdf_form', function () {
        subpoenaPdfForm();
    });

    subpoenaPdfForm();

    function subpoenaPdfForm() {

        var checkedValue = $('input.subpoena_pdf_form:checked');
        // Get the aria-controls value of the clicked radio button
        var ariaControls = checkedValue.attr('aria-controls');

        // Hide all other collapse elements
        $(".collapse").hide();

        // Show the selected collapse element using the aria-controls value
        $("#" + ariaControls).show();
    }

});