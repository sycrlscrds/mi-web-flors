

document.addEventListener('DOMContentLoaded', () => {
    const elements = document.querySelectorAll('.hidden');
    
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
            }
        });
    }, {
        threshold: 0.1
    });

    elements.forEach(element => {
        observer.observe(element);
    });
});


//Scroll imagen flores

document.addEventListener('scroll', function() {
    const backgroundImage = document.getElementById('background-image');
    const scrollPosition = window.scrollY;
    const fixedPosition = 250; // Cambia esto según dónde quieres que la imagen se quede fija

    if (scrollPosition < fixedPosition) {
        backgroundImage.style.top = `${scrollPosition}px`;
    } else {
        backgroundImage.style.top = `${fixedPosition}px`;
    }
});



document.addEventListener('scroll', function() {
    const backgroundImage2 = document.getElementById('background-image2');
    const scrollPosition = window.scrollY+350;
    const fixedPosition = 500; // Cambia esto según dónde quieres que la imagen se quede fija

    if (scrollPosition  < 350){
        backgroundImage2.style.top = 350;
    }

    else if (scrollPosition < fixedPosition) {
        backgroundImage2.style.top = `${scrollPosition}px`;
    } else {
        backgroundImage2.style.top = `${fixedPosition}px`;
    }
});


document.addEventListener('scroll', function() {
    const backgroundImage3 = document.getElementById('background-image3');
    const scrollPosition = window.scrollY+900;
    const fixedPosition = 1200; // Cambia esto según dónde quieres que la imagen se quede fija

    if (scrollPosition  < 900){
        backgroundImage3.style.top = 900;
    }

    else if (scrollPosition < fixedPosition) {
        backgroundImage3.style.top = `${scrollPosition}px`;
    } else {
        backgroundImage3.style.top = `${fixedPosition}px`;
    }
});



