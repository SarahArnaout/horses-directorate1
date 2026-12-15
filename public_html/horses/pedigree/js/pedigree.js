
const editModal =
    document.getElementById(
        'editModal'
    );

const addModal =
    document.getElementById(
        'addModal'
    );


function openModal(modal){

    modal.classList.add('show');

    document.body.style.overflow =
        'hidden';
}


function closeAllModals(){

    document
        .querySelectorAll(
            '.modal.show'
        )
        .forEach(
            modal=>{
                modal.classList.remove(
                    'show'
                );
            }
        );

    document.body.style.overflow =
        '';
}


document
    .querySelectorAll(
        '.js-close-modal'
    )
    .forEach(
        button=>{
            button.addEventListener(
                'click',
                closeAllModals
            );
        }
    );


document
    .querySelectorAll('.modal')
    .forEach(
        modal=>{

            modal.addEventListener(
                'click',
                event=>{

                    if(
                        event.target
                        === modal
                    ){
                        closeAllModals();
                    }
                }
            );
        }
    );


document.addEventListener(
    'keydown',
    event=>{

        if(event.key === 'Escape'){
            closeAllModals();
        }
    }
);


/* =========================================================
   EDIT
========================================================= */

document.querySelectorAll('.js-edit-horse')
    .forEach(
        button=>{

            button.addEventListener('click',()=>{
                    const horse =JSON.parse(button.dataset.horse);
                    document.getElementById('editHorseId').value =horse.id?? '';
                    document.getElementById('editParcelNumber').value =horse.parcel_number?? '';
                    document.getElementById('editTattooNumber').value =horse.tattoo_number?? '';
                    document.getElementById(
                            'editArabicName'
                        )
                        .value =
                            horse.arabic_name
                            ?? '';

                    document
                        .getElementById(
                            'editEnglishName'
                        )
                        .value =
                            horse.english_name
                            ?? '';

                    document
                        .getElementById(
                            'editGender'
                        )
                        .value =
                            horse.gender
                            ?? 'M';

                    document
                        .getElementById(
                            'editBirthDate'
                        )
                        .value =
                            horse.birth_date
                            ?? '';

                    document
                        .getElementById(
                            'editColor'
                        )
                        .value =
                            horse.color
                            ?? '';

                    document
                        .getElementById(
                            'editGovernorate'
                        )
                        .value =
                            horse.governorate_id
                            ?? '';

                    document
                        .getElementById(
                            'editHorseType'
                        )
                        .value =
                            horse.horse_type
                            ?? 'A';

                    document
                        .getElementById(
                            'editBreeder'
                        )
                        .value =
                            horse.breeder_id
                            ?? '';

                    document
                        .getElementById(
                            'editHalter'
                        )
                        .value =
                            horse.halter_id
                            ?? '';

                    openModal(
                        editModal
                    );
                }
            );
        }
    );


/* =========================================================
   ADD MISSING ANCESTOR
========================================================= */

document
    .querySelectorAll(
        '.js-add-ancestor'
    )
    .forEach(
        button=>{

            button.addEventListener(
                'click',
                ()=>{

                    const childId =
                        button.dataset.childId
                        ?? '';

                    const parentType =
                        button.dataset.parentType
                        ?? '';

                    const relation =
                        button.dataset.relation
                        ?? '';

                    document
                        .getElementById(
                            'addChildHorseId'
                        )
                        .value =
                            childId;

                    document
                        .getElementById(
                            'addParentType'
                        )
                        .value =
                            parentType;

                    document
                        .getElementById(
                            'addRelationText'
                        )
                        .value =
                            relation;

                    document
                        .getElementById(
                            'addGenderText'
                        )
                        .value =
                            parentType === 'F'
                                ? 'ذكر'
                                : 'أنثى';

                    document
                        .getElementById(
                            'addRelationInfo'
                        )
                        .textContent =
                            `سيتم إنشاء ${relation} وربطه مباشرة بالخيل الموجود في الجيل السابق.`;

                    openModal(
                        addModal
                    );
                }
            );
        }
    );

document.querySelectorAll("form[data-ped-confirm]").forEach(form => form.addEventListener("submit", event => { if (!window.confirm(form.dataset.pedConfirm)) event.preventDefault(); }));
