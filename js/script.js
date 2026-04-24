document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('toggleImageBtn');
    const imgContainer = document.getElementById('hiddenImageContainer');

    btn.addEventListener('click', () => {
        imgContainer.classList.toggle('show');
    });
});
