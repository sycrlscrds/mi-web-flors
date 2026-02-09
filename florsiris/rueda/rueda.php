<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your </title>
   
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fahkwang">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap">
</head>
<body>


<div class="podslider_wrap" data-slides="podslides">
  <div class="podslider_text">
    <p class="podslider_title"></p>
    <p class="podslider_descr"></p>
    <p class="podslider_boton"></p>
  </div>
  <div class="podslider_images">
    <img class="podslider_noxt" loading="lazy"  />
    <img class="podslider_next" loading="eager" />
    <img class="podslider_curr" loading="eager" />
    <img class="podslider_prev" loading="eager" />
    <img class="podslider_prov" loading="lazy"  />
  </div>
  <span class="podslider_goprev"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
    </svg></span>
  <span class="podslider_gonext"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
    </svg></span>
</div>


</body>


<style>
  /*Carousel*/
  
  
  .podslider_wrap {
      
    --speed: 750ms;
    --blur: 10px;
  }
  .podslider_wrap {
      margin-top: 150px;
      align-items: center;
    justify-content: center;
    height: 100vh;
    display: none;
    position: relative;
    width: 100%;
    

    overflow: hidden;
    transition: background var(--speed) linear;
    
  }
  .podslider_wrap.shown {
    display: block;
    flex-grow: 0;
    flex-shrink: 0;
  }
  @media (max-width: 767px) {
    .podslider_wrap {
      display: none;
      flex-flow: column;
      aspect-ratio: 6/12;
    }

    .podslider_wrap.shown {
    display: none;
    flex-grow: 0;
    flex-shrink: 0;
  }
  }
  @media (min-width: 768px) {
    .podslider_wrap {
      aspect-ratio: 16/6;
      height:50%
    }
  }
  
  
  .podslider_text {
  }
  @media (max-width: 767px) {
    .podslider_text {
      flex-basis: 50%;
      flex-shrink: 0;
      display: flex;
      flex-flow: column;
      height: 50%;
      padding: 20px;
      box-sizing: border-box;
      order: 2;
          color:#b3b3b3;
    }
  }
  @media (min-width: 768px) {
    .podslider_text {
      position: absolute;
      top   : 20px;
      left  : 10%;
      width : 40%;
      color:black;
    }
  }
  .podslider_title {
      margin : 0px 0px 20px 0px;
      font-family: 'Fahkwang', sans-serif;
      font-size  : 4rem;
      font-weight: 700;
      color:black;

  }
  .podslider_descr {
      margin : 0px 0px 20px 0px;
      font-family: 'Monserrat', sans-serif;
      font-size  : 18px;
      font-weight: 100;
      color:black;
  }
  
  @media (max-width: 767px) {
    .podslider_title {
          margin-left:30px;
      
      
    }
  }
  
  @media (max-width: 767px) {
    .podslider_descr {
          margin:30px;
      flex-shrink: 1;
      
    }
  }
  
  
  .podslider_boton {
      display: inline-block;
      margin : 0px 0px 0px 0px;
      padding: 10px;
      font-family: var(--font-title);
      font-size  : 24px;
      font-weight: 400;
      border-radius: 25px;
      background-color: rgba(221, 230, 202, 1);
      color:rgba(161, 171, 140, 1);
      text-align:center;
  }
  .podslider_boton:hover{
      cursor: pointer;
      background-color: white;
      color:  rgba(161, 171, 140, 1);
      border:solid 1px;
  }
  
  @media (max-width: 767px) {
    .podslider_boton {
          margin:30px;
      flex-shrink: 1;
          display: inline-block;
    }
  }
  
  
  .podslider_images {
  }
  @media (max-width: 767px) {
    .podslider_images {
      position: absolute;
      width:100%;
          margin:0;
          bottom: 50px;
          display: block ;
      
    }
  }
  @media (min-width: 768px) {
    .podslider_images {
      position: relative;
      width : 50%;
      height: 70%;
      margin : 5px 5px 5px 50%;
    /*	border: 1px solid black; */
    }
  }
  
  
  
  
  .podslider_prev,
  .podslider_prov,
  .podslider_curr,
  .podslider_next,
  .podslider_noxt {
    position: absolute;
    top   : 0%;
    left  : 0%;
    width : calc(4 * var(--grid-size-x));
    height: calc(4 * var(--grid-size-y));
    object-fit: contain;
    transform-origin: top left;
  }
  .podslider_prev.foreward,
  .podslider_prov.foreward,
  .podslider_curr.foreward,
  .podslider_next.foreward,
  .podslider_noxt.foreward,
  .podslider_prev.backward,
  .podslider_prov.backward,
  .podslider_curr.backward,
  .podslider_next.backward,
  .podslider_noxt.backward {
    transition: transform var(--speed) cubic-bezier(0.5, 0, 0.25, 1), filter var(--speed) cubic-bezier(0.5, 0, 0.25, 1);
  }
  @media (max-width: 767px) {
    .podslider_noxt {
      filter: blur(var(--blur));
      transform: translate(calc(-4 * var(--grid-size-x)), calc(+1 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_noxt.backward {
    }
    .podslider_noxt.foreward {
      filter: blur(var(--blur));
      transform: translate(calc(+1 * var(--grid-size-x)), calc(+1 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_next {
      filter: blur(var(--blur));
      transform: translate(calc(+1 * var(--grid-size-x)), calc(+1 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_next.backward {
      filter: blur(var(--blur));
      transform: translate(calc(-4 * var(--grid-size-x)), calc(+1 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_next.foreward {
      filter: blur(0px);
      transform: translate(calc(+2 * var(--grid-size-x)), calc(+4 * var(--grid-size-y))) scale(1.0);
    }
    .podslider_curr {
      filter: blur(0px);
      transform: translate(calc(+2 * var(--grid-size-x)), calc(+4 * var(--grid-size-y))) scale(1.0);
    }
    .podslider_curr.backward {
      filter: blur(var(--blur));
      transform: translate(calc(+1 * var(--grid-size-x)), calc(+1 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_curr.foreward {
      filter: blur(var(--blur));
      transform: translate(calc(+5 * var(--grid-size-x)), calc(+1 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_prev {
      filter: blur(var(--blur));
      transform: translate(calc(+5 * var(--grid-size-x)), calc(+1 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_prev.backward {
      filter: blur(0px);
      transform: translate(calc(+2 * var(--grid-size-x)), calc(+4 * var(--grid-size-y))) scale(1.0);
    }
    .podslider_prev.foreward {
      filter: blur(var(--blur));
      transform: translate(calc(+9 * var(--grid-size-x)), calc(+1 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_prov {
      filter: blur(var(--blur));
      transform: translate(calc(+9 * var(--grid-size-x)), calc(+1 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_prov.backward {
      filter: blur(var(--blur));
      transform: translate(calc(+5 * var(--grid-size-x)), calc(+1 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_prov.foreward {
    }
  
  }
  @media (min-width: 768px) {
    .podslider_noxt {
      filter: blur(var(--blur));
      transform: translate(calc(+9 * var(--grid-size-x)), calc(+0 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_noxt.backward {
    }
    .podslider_noxt.foreward {
      filter: blur(var(--blur));
      transform: translate(calc(+5 * var(--grid-size-x)), calc(+0 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_next {
      filter: blur(var(--blur));
      transform: translate(calc(+5 * var(--grid-size-x)), calc(+0 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_next.backward {
      filter: blur(var(--blur));
      transform: translate(calc(+9 * var(--grid-size-x)), calc(+0 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_next.foreward {
      filter: blur(0px);
      transform: translate(calc(+1 * var(--grid-size-x)), calc(+2 * var(--grid-size-y))) scale(1.0);
    }
    .podslider_curr {
      filter: blur(0px);
      transform: translate(calc(+1 * var(--grid-size-x)), calc(+2 * var(--grid-size-y))) scale(1.0);
    }
    .podslider_curr.backward {
      filter: blur(var(--blur));
      transform: translate(calc(+5 * var(--grid-size-x)), calc(+0 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_curr.foreward {
      filter: blur(var(--blur));
      transform: translate(calc(+5 * var(--grid-size-x)), calc(+6 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_prev {
      filter: blur(var(--blur));
      transform: translate(calc(+5 * var(--grid-size-x)), calc(+6 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_prev.backward {
      filter: blur(0px);
      transform: translate(calc(+1 * var(--grid-size-x)), calc(+2 * var(--grid-size-y))) scale(1.0);
    }
    .podslider_prev.foreward {
      filter: blur(var(--blur));
      transform: translate(calc(+9 * var(--grid-size-x)), calc(+6 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_prov {
      filter: blur(var(--blur));
      transform: translate(calc(+9 * var(--grid-size-x)), calc(+6 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_prov.backward {
      filter: blur(var(--blur));
      transform: translate(calc(+5 * var(--grid-size-x)), calc(+6 * var(--grid-size-y))) scale(0.5);
    }
    .podslider_prov.foreward {
    }
  }
  
  
  .podslider_goprev,
  .podslider_gonext {
    position: absolute;
    width : 48px;
    height: 48px;
    cursor: pointer;
      color: black;
  }
  @media (max-width: 767px) {
    .podslider_goprev,
    .podslider_gonext {
      top   : calc(25% - 24px);
    }
  }
  @media (min-width: 768px) {
    .podslider_goprev,
    .podslider_gonext {
      top   : calc(50% - 24px);
    }
  }
  .podslider_goprev {
    left  : 10px;
  }
  .podslider_gonext {
    right : 10px;
  }
  
  
  </style>


<script>

  //SLIDER DE INICIO, SIGNOS ELEMENTOS

const podslides = [
	{
		title: 'Envío de Flores a Domicilio',
		descr: 'Sorprende a tus seres queridos con un hermoso ramo de flores frescas. Ofrecemos envíos rápidos y seguros en la valldigna (Tavernes, Simat y Benifairó) y áreas cercanas',
		boton: 'Envíos',
		src: 'rueda/data/img/gerbera_naranja.png',
		srcset: '',
		url: '../../about.html'
		
	},
	{
		title: 'Ramos Personalizados de Flores Frescas',
		descr: 'Descubre nuestra selección de ramos de flores frescas, perfectos para cumpleaños, aniversarios y más. Entrega rápida y a domicilio ¡Personaliza tu ramo con las flores que más te gusten!',
		boton: 'Ramos',
		src: 'rueda/data/img/orquidea_amarilla.png',
		srcset: '',
		url: 'html/fuego.html'
		
	},

	{
		title: 'Arreglos florales para eventos',
		descr: 'Diseñamos arreglos florales únicos para bodas, eventos y más, además contamos con un asesor de interiorismo.',
		boton: 'Galería',
		src: 'rueda/data/img/rosa_rosa.png',
		srcset: '',
		url: 'html/agua.html'
		
	},
];

class PodSliders {

	constructor(elm) {
		this.elm_wrap   = elm;
		this.elm_text   = elm.querySelector('.podslider_text');
		this.elm_image  = elm.querySelector('.podslider_images');
		this.elm_title  = elm.querySelector('.podslider_title');
		this.elm_descr  = elm.querySelector('.podslider_descr');
		this.elm_boton  = elm.querySelector('.podslider_boton');
		this.elm_noxt   = elm.querySelector('.podslider_noxt');
		this.elm_next   = elm.querySelector('.podslider_next');
		this.elm_curr   = elm.querySelector('.podslider_curr');
		this.elm_prev   = elm.querySelector('.podslider_prev');
		this.elm_prov   = elm.querySelector('.podslider_prov');
		this.elm_goprev = elm.querySelector('.podslider_goprev');
		this.elm_gonext = elm.querySelector('.podslider_gonext');

		this.elm_curr.addEventListener('transitionend', this.stopped.bind(this));

		const varname = elm.dataset.slides;
		this.slides  = eval(varname) || [];
		this.idx_min = 0;
		this.idx_cur = 0;
		this.idx_max = this.slides.length-1;

		const resized = (entries) => {
			this.elm_wrap.style.setProperty('--grid-size-x', (this.elm_image.offsetWidth / 8)+'px');
			this.elm_wrap.style.setProperty('--grid-size-y', (this.elm_image.offsetHeight / 8)+'px');
		};
		resized();
		(new ResizeObserver(resized)).observe(this.elm_image);

		this.render(false);
    this.elm_wrap.classList.add('shown')
		this.elm_goprev.addEventListener('click', this.render.bind(this, -1));
		this.elm_gonext.addEventListener('click', this.render.bind(this, +1));





		 // Añade el manejador de eventos al botón en el constructor
		 this.elm_boton.addEventListener('click', () => {
            const currentSlide = this.get_slides(this.idx_cur)[2];
            const url = currentSlide.url;

            if (url) {
                window.location.href = url;
            }
        });


	}

	render(moves) {
		const slides = this.get_slides(this.idx_cur);

		if(moves===false) {
			this.elm_prov.src = slides[0].blob || slides[0].src;
			this.elm_prev.src = slides[1].blob || slides[1].src;
			this.elm_curr.src = slides[2].blob || slides[2].src;
			this.elm_next.src = slides[3].blob || slides[3].src;
			this.elm_noxt.src = slides[4].blob || slides[4].src;
		} else {
			if(-1===moves) if(--this.idx_cur<this.idx_min) this.idx_cur = this.idx_max;
			if(+1===moves) if(++this.idx_cur>this.idx_max) this.idx_cur = this.idx_min;
			const cname = moves<0 ? 'backward' : 'foreward';
			this.elm_prov.classList.add(cname);
			this.elm_prev.classList.add(cname);
			this.elm_curr.classList.add(cname);
			this.elm_next.classList.add(cname);
			this.elm_noxt.classList.add(cname);
		}

		this.elm_title.innerHTML = slides[2].title;
		this.elm_descr.innerHTML = slides[2].descr;
		this.elm_boton.innerHTML = slides[2].boton;
		this.elm_wrap.style.background = slides[2].bg;

	}


	
	stopped() {
		this.elm_prov.classList.remove('foreward'); this.elm_prov.classList.remove('backward');
		this.elm_prev.classList.remove('foreward'); this.elm_prev.classList.remove('backward');
		this.elm_curr.classList.remove('foreward'); this.elm_curr.classList.remove('backward');
		this.elm_next.classList.remove('foreward'); this.elm_next.classList.remove('backward');
		this.elm_noxt.classList.remove('foreward'); this.elm_noxt.classList.remove('backward');
		this.render(false);
	}

	get_slides(idx) {
		let x1, x2, x3, x4, x5;
		const slides = [];
		x1 = idx-2; if(x1<this.idx_min) x1 = x1 + this.idx_max + 1; slides.push(this.slides[x1]);
		x2 = idx-1; if(x2<this.idx_min) x2 = x2 + this.idx_max + 1; slides.push(this.slides[x2]);
		x3 = idx;                                                   slides.push(this.slides[x3]);
		x4 = idx+1; if(x4>this.idx_max) x4 = x4 - this.idx_max - 1; slides.push(this.slides[x4]);
		x5 = idx+2; if(x5>this.idx_max) x5 = x5 - this.idx_max - 1; slides.push(this.slides[x5]);
		console.log(idx, '>', x1, x2, x3, x4, x5);
		return slides;
	}

}

document.querySelectorAll('.podslider_wrap').forEach(elm => new PodSliders(elm));




// Buscar la flecha
let flecha = document.querySelector("#flecha");

// Function para ir suavemente
// al principio de la página 
flecha.onclick = function() {
    // Donde y como?
    let how = {
        top: 0,
        behavior: "smooth"
    };
    // Hacer el scroll
    window.scrollTo(how);
}





</script>
</html>