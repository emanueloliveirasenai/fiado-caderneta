document.addEventListener('DOMContentLoaded', () => {

    const mensagemErro = document.querySelector('.erro');

    if (mensagemErro) {

        setTimeout(() => {
            mensagemErro.classList.add('fade-out');
        }, 4500); 

        setTimeout(() => {
            mensagemErro.style.display = 'none';
        }, 5000)
    }
});