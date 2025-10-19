<!DOCTYPE html>
<html lang="PL">
<meta charset="UTF-8">
<title>Formularz</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://molton.pl/gfx/pol/style.css.gzip">
<link rel="stylesheet" href="https://molton.pl/data/designs/xsl/2_211/gfx/pol/custom.css">
<body>

<style>
    .head-ev {
        margin-top: 85px !important;
        padding-left: 10px !important;
    }
</style>

<?php require_once 'includes.php'; ?>

<div class="head-ev">
    <div class="logo-ev">
        <a target="_parent" href="https://molton.pl/">
            <img src="https://molton.pl/data/gfx/mask/pol/logo_1_big.png" alt="">
        </a>
    </div>
    <div class="menu-ev">
        <ul>
            <li><a target="_parent" href="https://molton.pl/pl/cms/klub-molton-v2-59.html">Strona główna</a></li>
            <li><a target="_parent" href="https://molton.pl/pl/cms/klub-molton-zapisz-sie-53.html">Zarejestruj się</a></li>
            <!-- <li><a href="#">Zasady</a></li> -->
            <li><a target="_parent" href="https://molton.pl/pl/cms/regulamin-klubu-molton-60.html">Regulamin</a></li>
        </ul>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
    
        <div class="row align-items-center">
            <div class="col-md-5 mr-auto">
                <div class="row ">
                    <div class="col-md-12">
                        <h1>Dołącz do Klubu Molton every day</h1>
                    </div>
                </div>

                <form action="send.php" method="POST">
                    
                    <div class="row form-row">
                        <div class="col-md-12">
                            <input type="text" id="first-name" name="first-name" value="" class="form-control" placeholder="Imię">         
                        </div>
                        <div class="col-md-12">
                            <input type="text" id="surname" name="surname" value="" class="form-control" placeholder="Nazwisko">            
                        </div>
                    </div>

                    <div class="row form-row">
                        <div class="col-md-12">
                            <label for="birthday" style="margin-bottom: 10px;">Podaj nam datę swoich urodzin i otrzymaj prezent urodzinowy:</label>
                            <input type="date" id="birthday" name="birthday" value="" class="form-control" placeholder="Data urdzenia">         
                        </div>
                    </div>

                    <div class="row form-row">
                        <div class="col-md-12">
                            <input required="required" type="email" id="mail" name="mail" value="" class="form-control" placeholder="Adres email *">         
                        </div>
                        <div class="col-md-12">
                            <input required="required" type="tel" id="telephone" name="telephone" value="" class="form-control" placeholder="Telefon komórkowy *">            
                        </div>
                    </div>

                    <!-- <div class="row form-row options">
                        <div class="col-md-12">
                            <select name="odbior" id="odbior">
                                <option value="W jaki sposób odbiorę kartę" disabled selected>W jaki sposób odbiorę kartę?</option>
                                <option value="do-zamowienia">proszę załączyć do zamówienia</option>
                                <option value="w-salonie">w salonie</option>
                                <option value="wysylka">proszę o wysyłkę na adres</option>
                            </select>
                        </div>
                    </div> -->



                    <div id="salons">
                        <div class="row form-row">
                            <div class="col-md-12">
                                <select id="salon" name="salon" class="form-control">
                                    <option value="">Wybierz salon</option>
                                    <?php
                                        foreach($salony as $salon) {
                                            echo '<option value="'.$salon.'">'.$salon.'</option>';
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="send_data">
                        <div class="row form-row">
                            <div class="col-md-12">
                                <input type="text" id="adress" name="adress" value="" class="form-control" placeholder="Adres">         
                            </div>
                        </div>
                        <div class="row form-row">
                            <div class="col-md-6">
                                <input type="text" id="postcode" name="postcode" value="" class="form-control" placeholder="Kod pocztowy">            
                            </div>
                            <div class="col-md-6">
                                <input type="text" id="city" name="city" value="" class="form-control" placeholder="Miasto">            
                            </div>
                        </div>
                    </div>

                    <div class="row form-row register-shop terms">
                        <div class="col-12 term-col">
                            <input type="checkbox" id="register-shop" name="register-shop">
                            <label for="register-shop">Zarejestruj konto w sklepie internetowym.</label>
                        </div>
                    </div>

                    <div class="register-fields">
                        <div class="row form-row">
                            <div class="col-md-6">
                                <input type="text" id="login" name="login" value="" class="form-control" placeholder="login *">            
                            </div>
                            <div class="col-md-6">
                                <input type="password" id="password" name="password" value="" class="form-control" placeholder="Hasło *">            
                            </div>
                        </div>

                        <div class="row form-row">
                            <div class="col-md-12">
                                <input type="text" id="city-register" name="city-register" value="" class="form-control" placeholder="Miasto *">            
                            </div>
                        </div>

                        <div class="row form-row">
                            <div class="col-md-6">
                                <input type="text" id="street" name="street" value="" class="form-control" placeholder="Ulica *">            
                            </div>
                            <div class="col-md-6">
                                <input type="text" id="zip-code" name="zip-code" value="" class="form-control" placeholder="Kod pocztowy *">            
                            </div>
                        </div>
                    </div>

                    <div class="row form-row terms">
                        <div class="col-12 term-col">
                            <input type="checkbox" id="terms" name="terms" required="required">
                            <label for="terms">* Oświadczam, iż zapoznałam/em się z Klauzulą RODO oraz Polityką Prywatności.</label>
                        </div>
                    </div>
                    <div class="row form-row terms">
                        <div class="col-12 term-col">
                            <input type="checkbox" id="terms2" name="terms2" required="required">
                            <label for="terms2">* Wyrażam zgodę na przetwarzanie przez Molton Styl sp. z o.o. moich danych osobowych w celach związanych z Klubem MOLTON every day oraz oświadczam, iż zapoznałam/em się z Regulaminem Klubu MOLTON every day.</label>
                        </div>
                    </div>
                    <div class="row form-row terms">
                        <div class="col-12 term-col">
                            <input type="checkbox" id="terms3" name="terms3" required="required">
                            <label for="terms3">** Wyrażam zgodę na przetwarzanie przez Molton Styl Sp. z o.o. moich danych osobowych w celu przesyłania informacji handlowych za pomocą środków komunikacji elektronicznej.</label>
                        </div>
                    </div>
                    <div class="row form-row terms">
                        <div class="col-12 term-col">
                            <input type="checkbox" id="terms4" name="terms4" required="required">
                            <label for="terms4">** Wyrażam zgodę na używanie przez Molton Styl Sp. z o.o. telekomunikacyjnych urządzeń końcowych, których jestem użytkownikiem, dla celów marketingu bezpośredniego.</label>
                        </div>
                    </div>
            
                    <div class="row form-row">
                        <div class="col-12">
                            <p>* pola wymagane</br>
                            ** obowiązkowe podanie przynajmniej jednej opcji</p>
                        </div>
                    </div>

                    <div class="row form-row">
                        <div class="col-12">
                            <input type="submit" class="btn --solid --medium signin_button" value="Dołącz">
                        </div>
                    </div>
            
                </form> 

            </div>

            <div class="col-md-6">
                <div class="r-background" style="background-image: url('assets/img/zapis_foto.png');"></div>
            </div>
        </div>
        
    </div>
</div>

<script
  src="https://code.jquery.com/jquery-3.6.1.slim.js"
  integrity="sha256-tXm+sa1uzsbFnbXt8GJqsgi2Tw+m4BLGDof6eUPjbtk="
  crossorigin="anonymous">
</script>

<script>
    $('#odbior').on('change', function() {
        if($("#odbior option:selected").val() == 'wysylka') {
            $('#send_data').show();
            $('#salons').hide();
        } 
        if($("#odbior option:selected").val() == 'w-salonie') {
            $('#salons').show();
            $('#send_data').hide();
        } 
        if($("#odbior option:selected").val() == 'do-zamowienia') {
            $('#send_data').hide();
            $('#salons').hide();
        }
    });

    $('#terms3').on('change', function() {
        if ($('#terms3').is(':checked')) {
            $('#terms4').removeAttr('required');
        } else {
            $('#terms4').attr("required", "true");
        }
    });
    $('#terms4').on('change', function() {
        if ($('#terms4').is(':checked')) {
            $('#terms3').removeAttr('required');
        } else {
            $('#terms3').attr("required", "true");
        }
    });

    $('#register-shop').change(function() {
        if(this.checked) {
            $('.register-fields').show();
            $('#first-name').attr("required", "true");
            $('#surname').attr("required", "true");
            $('#login').attr("required", "true");
            $('#password').attr("required", "true");
            $('#city-register').attr("required", "true");
            $('#street').attr("required", "true");
            $('#zip-code').attr("required", "true");
        } else {
            $('.register-fields').hide();
            $('#first-name').removeAttr("required", "true");
            $('#surname').removeAttr("required", "true");
            $('#login').removeAttr("required", "true");
            $('#password').removeAttr("required", "true"); 
            $('#city-register').removeAttr("required", "true");
            $('#street').removeAttr("required", "true");
            $('#zip-code').removeAttr("required", "true");
        }
    });
</script>
</body>
</html>