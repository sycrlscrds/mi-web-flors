
<footer class="footer">
<div class="start-learning " >
  <div class="footer-start" id="blur-background">
    <div class="texts">
      <h2 class="section-title">Flors Iris</h2>
      <br>
      <h3 class="section-sub-heading">
        <span>¡Encantados de que formes parte de esto!</span>
      </h3>
    </div>
    <a href="../productos.php" class="button">
      <span class="label">Comprar</span>
    </a>
  </div>
</div>
      </footer>

<style>


.footer {
    display: block;
    width: 100%;
    position: relative;
    background-image: url('img/fondos/collage.png');
    background-size: cover;
    background-position: center;   
    padding: 150px 25px 50px 25px;
    padding-bottom: 15%;
    border-top-left-radius: 20px;
    border-top-right-radius: 20px;
    margin-top: 10%;
    z-index: -1;
}

.footer-start {
    display: flex;
    position: relative;
    align-items: center;
    justify-content: space-between;
    max-width: 100%;
    width: 75%;
    margin: auto;
    padding: 80px 100px;
    background: rgba(255, 255, 255, 0.5);
    background-size: 400% 400%;
    border-radius: 15px;
}

.start-learning {
    position: unset;
    left: 0;
    right: 0;
    
}

#blur-background {
    position: relative;
    z-index: 3;
    /* padding: 15px; */
    background-color: rgba(255, 255, 255, 0.5);
    backdrop-filter: blur(50px);
    border-radius: 30px;
}

.footer .inner {
    display: flex;
    align-items: self-start;
    justify-content: space-between;
    column-gap: 20px;
    row-gap: 20px;
    /* max-width: 1180px; */
    margin: auto;
    text-align: left;
}



.logo-info {
    text-align: left;
    line-height: 20px;
}

.copyright {
    color: black;
    font-size: 12px;
    line-height: 12px;
}

.footer .column {
    width: 100%;
    font-size: 14px;
    text-align: left;
}

.footer .column .column-title {
    font-weight: 700;
    font-size: 16px;
    margin-bottom: 0.5em;
    color: #fff;
}

.footer .column .column-title:not(:first-child) {
    margin-top: 1em;
}

.illustration {
    left: 8%;
    position: absolute;
    top: -28px;
    width: 50%;
    height: auto;
}

a.button {
    display: inline-flex;
    position: relative;
    height: 60px;
    margin-right: 20px;
    flex-direction: row;
    align-items: center;
    overflow: hidden;
    background: #fff;
    color: #000000;
    border-radius: 36px;
    font-size: 16px;
    font-weight: 700;
    padding: 0 30px;
    text-decoration: unset;
    box-shadow: 0px 24px 74px rgba(255, 255, 255, 0.2);
}

.section-title {
    font-size: 44px;
    font-weight: 700;
    color: #fff;
}

.section-sub-heading {
    font-size: 22px;
    font-weight: 400;
    color: #fff;
}

.section-sub-heading span {
    opacity: 0.6;
}

.section-sub-heading strong {
    font-weight: 600;
}

@media only screen and (max-width: 990px) and (min-width: 200px) {

    .footer .inner {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }

    .start-learning {
        position: unset;
        display: flex;
        align-items: center;
    }

    .footer-start {
        /* width: 50%; */
        display: block;
        padding: 30px 20px;
        /* margin: 30px 0; */
        bottom: 50px;
    }

    .section-title {
        font-size: 30px;
    }

    .section-sub-heading {
        font-size: 18px;
    }

    .footer {
        margin-top: 10%;
    }

    a.button {
        height: 50px;
        margin-top: 10px;
    }

    .column.is-logo {
        order: 4;
    }
}

</style>
    