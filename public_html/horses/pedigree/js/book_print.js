
function downloadBookPdf(){
    // بدون mPDF أو Composer: استخدم حفظ PDF المدمج في المتصفح.
    window.print();
}

document.querySelectorAll("[data-ped-print]").forEach(button => button.addEventListener("click", () => window.print()));

document.querySelectorAll("[data-ped-download]").forEach(button => button.addEventListener("click", downloadBookPdf));
