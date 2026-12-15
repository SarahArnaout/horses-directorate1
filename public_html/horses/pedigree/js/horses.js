
const modal=document.getElementById('editModal');

document.querySelectorAll('.edit-btn').forEach(btn=>{
    btn.addEventListener('click',()=>{
        const h=JSON.parse(btn.dataset.horse);

        document.getElementById('editHorseId').value=h.id??'';
        document.getElementById('editTattooNumber').value=h.tattoo_number??'';
        document.getElementById('editArabicName').value=h.arabic_name??'';
        document.getElementById('editEnglishName').value=h.english_name??'';
        document.getElementById('editBreeder').value=h.breeder_id??'';
        document.getElementById('editHalter').value=h.halter_id??'';
        document.getElementById('editGender').value=h.gender??'M';
        document.getElementById('editColor').value=h.color??'';
        document.getElementById('editBirthDate').value=h.birth_date??'';

        modal.classList.add('show');
        document.body.style.overflow='hidden';
    });
});

function closeM(){modal.classList.remove('show');document.body.style.overflow=''}
document.getElementById('closeModal').onclick=closeM;
modal.addEventListener('click',e=>{if(e.target===modal)closeM()});
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeM()});
