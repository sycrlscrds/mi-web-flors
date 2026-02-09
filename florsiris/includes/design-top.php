
    
    <style>
      
        #background {
            position: absolute;
            /* top: 0;
            left: 0; */
            width: calc(100% + 50px);
            height: calc(100% + 50px);
            z-index: -1;
            background-image: url('img/fondos/collage.png');
            background-size: cover;
            background-position: center;
            filter: blur(10px);
            transition: filter 0.1s ease, background-position 0.5s ease, transform 0.1s ease; /* Agrega transición para el movimiento */
        }

        #content {
            z-index: -1;
            position: relative;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            font-size: 50px;
            color: white;
            font-family: 'Fahkwang', sans-serif;
        }

       
    </style>


    <div id="background"></div>
    <div id="content">
        <img id="img-logo" src="img/logos/flors_iris.png" alt="" style="width: 1000px">
    </div>
    

    <script>
        // Debouncing function
        function debounce(func, delay) {
            let timer;
            return function() {
                const context = this;
                const args = arguments;
                clearTimeout(timer);
                timer = setTimeout(() => {
                    func.apply(context, args);
                }, delay);
            };
        }

        document.body.addEventListener('mousemove', debounce(function(e) {
            const mouseX = e.clientX;
            const mouseY = e.clientY;

            const distanceToCenter = Math.sqrt(Math.pow(window.innerWidth / 2 - mouseX, 2) + Math.pow(window.innerHeight / 2 - mouseY, 2));

            const blurValue = distanceToCenter / 100;
            const zOffset = (distanceToCenter - 500) / 50;

            const offsetX = (mouseX - window.innerWidth / 2) / 50;
            const offsetY = (mouseY - window.innerHeight / 2) / 50;

            /* document.getElementById('background').style.filter = `blur(${blurValue}px)`; */
            document.getElementById('background').style.backgroundPosition = `${50 + offsetX}% ${50 + offsetY}%`;
            document.getElementById('background').style.transform = `translateZ(${zOffset}px)`;
        }, 10)); // Delay de 10ms
    </script>
</body>
</html>

