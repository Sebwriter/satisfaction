(function ($, window, document) {
    'use strict';

    const homepage = $('#homepage');

    const categoryDiv = $('#category');
    const overCategorySelect = $('#achievement_overCategory');
    const categorySelect = $('#achievement_category');
    const description = $('#achievement_description');
    const mentalPointsInput = $('#achievement_mentalPoints');
    const physicalPointsInput = $('#achievement_physicalPoints');
    const hidden = $('.hidden');

    const mentalStatusAmount = $('#mental-status-amount > span');
    const mentalStatusVariation = $('#mental-status-variation > span');
    const mentalGaugeAmount = $('#mental-gauge-amount > span');
    const physicalStatusAmount = $('#physical-status-amount > span');
    const physicalStatusVariation = $('#physical-status-variation > span');
    const physicalGaugeAmount = $('#physical-gauge-amount > span');

    const mentalStatusLevel = $('#mental-status-level');
    const mentalGaugeLevel = $('#mental-gauge-level');
    const physicalStatusLevel = $('#physical-status-level');
    const physicalGaugeLevel = $('#physical-gauge-level');

    const validationChechboxes = $('.validation-checkbox');
    const validationDates = $('.validation-date');
    const deleteAchievements = $('.delete-achievement');


    // mentalStatusVariation.text('+' + 1);


    if (homepage.length > 0) {
        $(window).on("load", function () {
            displayGauge();
            console.log(mentalStatusAmount[0].textContent);
        });

        let categoryData = [];

        overCategorySelect.on("change", function () {
            let overCategoryId = $(this).val();

            if (!overCategoryId) {
                populateSelect(categorySelect, [], 'Choisir une Catégorie');
                for (const element of hidden) {

                    $(element).addClass('hidden');
                }
                return;
            }

            let url = '/get-categories/' + overCategoryId;
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    categoryData = data;
                    console.log(categoryData, categorySelect);

                    populateSelect(categorySelect, categoryData, 'Choisir une Catégorie');
                    for (const element of hidden) {

                        $(element).addClass('hidden');
                    }
                    categoryDiv.removeClass("hidden");

                    categorySelect.on("change", function () {
                        let categoryId = $(this).val();
                        console.log("categoryId : " + categoryId, categoryData[0].id);
                        let category = categoryData.find(catego => (catego.id).toString() === categoryId);
                        console.log(category);
                        mentalPointsInput.val(category.suggestedMental);
                        physicalPointsInput.val(category.suggestedPhysical);
                        for (const element of hidden) {

                            $(element).removeClass('hidden');
                        }
                        description.focus();

                    })

                    //TODO : déplacer dans sélection catégorie
                    // for(const element of hidden) {
                    //     console.log(element)
                    // }

                    // $bonusMin.val('');
                    // $bonusMax.val('');
                });
        });


        validationChechboxes.on("change", function () {
            let id = $(this).data("id");


            let validation = $(this).prop('checked');
            let dateInput = validationDates.filter(function () {
                return $(this).data('id') === id;
            });
            let url = ("/achievement-validation");
            let data = {
                id: id,
                validation: validation,
                effectiveAt: dateInput.val()
            }
            fetch(url, {
                method: 'POST',
                // headers: {
                //     'Content-Type': 'application/json'
                // },
                body: JSON.stringify(data)
            })
                .then(r => r.json())
                .then(r => {
                    console.log(r, r.isEffective);
                    changeVariations(r.variations);

                    displayGauge()
                    dateInput.prop('disabled', r.isEffective);


                });


        })


        function displayGauge() {
            mentalStatusLevel.css('max-height', mentalStatusAmount[0].textContent * 2);
            physicalStatusLevel.css('max-height', physicalStatusAmount[0].textContent * 2);
            if (mentalGaugeAmount[0].textContent < 0) {
                mentalGaugeLevel.css('max-height', 0);
            } else {
                mentalGaugeLevel.css('max-height', mentalGaugeAmount[0].textContent * 20);
            }

            if (physicalGaugeAmount[0].textContent < 0) {
                physicalGaugeLevel.css('max-height', 0);
            } else {
                physicalGaugeLevel.css('max-height', physicalGaugeAmount[0].textContent * 20);
            }
        }

        function changeVariations(variations) {
            mentalStatusVariation.text(manageSymbole(variations.mental));
            mentalGaugeAmount.text(manageSymbole(variations.mentalGauge));
            physicalStatusVariation.text(manageSymbole(variations.physical));
            physicalGaugeAmount.text(manageSymbole(variations.physicalGauge));
        }

        function populateSelect(select, data, placeholder) {
            select.empty();
            select.append($('<option>').val('').text(placeholder));
            data.forEach(item => {
                select.append($('<option>').val(item.id).text(item.name));
            });
        }

        function manageSymbole(int) {
            if (int >= 0) {
                return "+" + int;
            } else {
                return int;
            }
        }

    }


})($, window, document)