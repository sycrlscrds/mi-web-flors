<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
</head>
<body>
   

<!-- Slider -->

<div class="slider">



<input type="radio" name="testimonial" id="t-1" checked>
<input type="radio" name="testimonial" id="t-2">
<input type="radio" name="testimonial" id="t-3">
<input type="radio" name="testimonial" id="t-4">
<input type="radio" name="testimonial" id="t-5">
<div class="testimonials">
    <label class="item tarjeta1" for="t-1">
        <img src="img/images/slide1.png">
        <h1>Producto 1</h1>
    </label>
    <label class="item tarjeta2" for="t-2">
        <img src="img/images/slide2.png">
        <h1>Producto 2</h1>
    </label>
    <label class="item tarjeta3" for="t-3">
        <img src="img/images/slide3.png">
        <h1>Producto 3</h1>
    </label>
    <label class="item tarjeta4" for="t-4">
        <img src="img/images/slide4.png">
        <h1>Producto 4</h1>
    </label>
    <label class="item tarjeta5" for="t-5">
        <img src="img/images/slide5.png">
        <h1>Producto 5</h1>
    </label>
</div>
<br />
<div class="dots">
    <label for="t-1"></label>
    <label for="t-2"></label>
    <label for="t-3"></label>
    <label for="t-4"></label>
    <label for="t-5"></label>
</div>
</div>
<style>

/*============= SLIDER ANIMALES EN ADOPCIÃ“N ================*/

.slider {
margin-top:25rem;
text-align: center;
}

.nombre-mascota {
margin: 50px;
}

.slider input {
display: none;
}

.testimonials {
display: flex;
align-items: center;
justify-content: center;
position: relative;
min-height: 350px;
/* perspective: 1000px; */
overflow: hidden;
}

.testimonials .item {
width: 300px;
height: 300px;
border-radius: 10px;
border-width: 50px;
border-color: #E71B76;
position: absolute;
top: 0;
box-sizing: border-box;
text-align: center;
transition: transform 0.4s;
user-select: none;
cursor: pointer;
}

.testimonials .item h1 {
font-size: 24px;
color: black;
overflow: hidden;
margin-top: 15px;
font-family:'Montserrat';
}

label h1 {
color: black;
font-family:'Montserrat';
}

.tarjeta1 img {
width: 100%;
height: 100%;
background-size: cover;
border-radius: 10px;

}


.tarjeta2 img {
width: 100%;
height: 100%;
background-size: cover;
border-radius: 10px;

}

.tarjeta3 img {
width: 100%;
height: 100%;
background-size: cover;
border-radius: 10px;

}

.tarjeta4 img {
width: 100%;
height: 100%;
background-size: cover;
border-radius: 10px;

}

.tarjeta5 img {
width: 100%;
height: 100%;
background-size: cover;
border-radius: 10px;

}

.dots {
display: flex;
justify-content: center;
align-items: center;
margin-bottom: 10vh;
}

.dots label {
height: 5px;
width: 5px;
border-radius: 50%;
cursor: pointer;
background-color: rgba(221, 230, 202, 1);
margin: 7px;
transition-duration: 0.2s;
}

#t-1:checked~.dots label[for="t-1"],
#t-2:checked~.dots label[for="t-2"],
#t-3:checked~.dots label[for="t-3"],
#t-4:checked~.dots label[for="t-4"],
#t-5:checked~.dots label[for="t-5"] {
transform: scale(2);
background-color: rgba(203, 209, 192, 1);

}

#t-1:checked~.dots label[for="t-2"],
#t-2:checked~.dots label[for="t-1"],
#t-2:checked~.dots label[for="t-3"],
#t-3:checked~.dots label[for="t-2"],
#t-3:checked~.dots label[for="t-4"],
#t-4:checked~.dots label[for="t-3"],
#t-4:checked~.dots label[for="t-5"],
#t-5:checked~.dots label[for="t-4"] {
transform: scale(1.5);
}

#t-1:checked~.testimonials label[for="t-3"],
#t-2:checked~.testimonials label[for="t-4"],
#t-3:checked~.testimonials label[for="t-5"],
#t-4:checked~.testimonials label[for="t-1"],
#t-5:checked~.testimonials label[for="t-2"] {
transform: translate3d(900px, 0, -90px) ;
z-index: 2;
}

#t-1:checked~.testimonials label[for="t-2"],
#t-2:checked~.testimonials label[for="t-3"],
#t-3:checked~.testimonials label[for="t-4"],
#t-4:checked~.testimonials label[for="t-5"],
#t-5:checked~.testimonials label[for="t-1"] {
transform: translate3d(400px, 0, -90px) ;
z-index: 3;
}

#t-2:checked~.testimonials label[for="t-1"],
#t-3:checked~.testimonials label[for="t-2"],
#t-4:checked~.testimonials label[for="t-3"],
#t-5:checked~.testimonials label[for="t-4"],
#t-1:checked~.testimonials label[for="t-5"] {
transform: translate3d(-400px, 0, -90px) ;
z-index: 3;
}

#t-3:checked~.testimonials label[for="t-1"],
#t-4:checked~.testimonials label[for="t-2"],
#t-5:checked~.testimonials label[for="t-3"],
#t-2:checked~.testimonials label[for="t-5"],
#t-1:checked~.testimonials label[for="t-4"] {
transform: translate3d(-900px, 0, -90px);

}

#t-1:checked~.testimonials label[for="t-1"],
#t-2:checked~.testimonials label[for="t-2"],
#t-3:checked~.testimonials label[for="t-3"],
#t-4:checked~.testimonials label[for="t-4"],
#t-5:checked~.testimonials label[for="t-4"],
#t-5:checked~.testimonials label[for="t-5"] {

z-index: 4;
}
/* pantallamediana */
@media (min-width: 768px) and (max-width: 1199px) {
   .testimonials {
        /* perspective: 100px; */
        min-height: 200px;
    }

    .testimonials .item {
        width: 200px;
        height: 200px;
    }

    .dots {
        margin-bottom: 5vh;
    }

}

@media (max-width: 767px) {

   .testimonials {
        /* perspective: 60px; */
        min-height: 200px;
    }

    .testimonials .item {
        width: 200px;
        height: 200px;
    }

    .dots {
        margin-bottom: 5vh;
    }

}
</style>
</body>
</html>