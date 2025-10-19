<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://molton.pl/gfx/pol/style.css.gzip">
<link rel="stylesheet" href="https://molton.pl/data/designs/xsl/2_211/gfx/pol/custom.css">

<?php require_once 'includes.php'; ?>

<?php

    $codes = new actions();
    $codes_array = $codes->getCode();

    $code = $codes_array["code"];
    $id = $codes_array["id"];    

    if(!empty($_POST['mail'])) {

        $checkMail = $codes->checkMail();
            
        if($checkMail == false) {
            $update_code_status = $codes->changeStatus($id);
            $new_user = $codes->addUser($code);
        
            $name = $new_user["name"];
            $mail_user = $new_user["mail"];
            $mail_body    = '
                <table
                    style="border-collapse: collapse; table-layout: fixed; border-spacing: 0; mso-table-lspace: 0pt; mso-table-rspace: 0pt; vertical-align: top; min-width: 320px; margin: 0 auto; background-color: #ffffff; width: 100%;"
                    cellpadding="0"
                    cellspacing="0"
                >
                    <tbody>
                        <tr style="vertical-align: top;">
                            <td style="word-break: break-word; border-collapse: collapse !important; vertical-align: top;">
                                <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td align="center" style="background-color: #ffffff;"><![endif]-->
                                <div class="u-row-container" style="padding: 0px; background-color: transparent;">
                                    <div class="u-row" style="margin: 0 auto; min-width: 320px; max-width: 720px; overflow-wrap: break-word; word-wrap: break-word; word-break: break-word; background-color: transparent;">
                                        <div style="border-collapse: collapse; display: table; width: 100%; background-color: transparent;">
                                            <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:720px;"><tr style="background-color: transparent;"><![endif]-->
                                            <!--[if (mso)|(IE)]><td align="center" width="720" style="width: 720px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;" valign="top"><![endif]-->
                                            <div class="u-col u-col-100" style="max-width: 320px; min-width: 720px; display: table-cell; vertical-align: top;">
                                                <div style="width: 100% !important;">
                                                    <!--[if (!mso)&(!IE)]><!--><div
                                                        style="padding: 0px; border-top: 0px solid transparent; border-left: 0px solid transparent; border-right: 0px solid transparent; border-bottom: 0px solid transparent;"
                                                    ><!--<![endif]-->
                                                        <table style="font-family: arial, helvetica, sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="overflow-wrap: break-word; word-break: break-word; padding: 0px; font-family: arial, helvetica, sans-serif;" align="left">
                                                                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td style="padding-right: 0px; padding-left: 0px;" align="center">
                                                                                        <a
                                                                                            href="https://molton.pl"
                                                                                            target="_blank"
                                                                                        >
                                                                                            <img
                                                                                                align="center"
                                                                                                border="0"
                                                                                                src="https://moltonapp.org/img/klub_mail_1200x1200.jpg"
                                                                                                alt="Molton - Z Myślą o Tobie"
                                                                                                title="Molton - Z Myślą o Tobie"
                                                                                                style="
                                                                                                    outline: none;
                                                                                                    text-decoration: none;
                                                                                                    -ms-interpolation-mode: bicubic;
                                                                                                    clear: both;
                                                                                                    display: inline-block !important;
                                                                                                    border: none;
                                                                                                    height: auto;
                                                                                                    float: none;
                                                                                                    width: 100%;
                                                                                                    max-width: 720px;
                                                                                                "
                                                                                                width="720"
                                                                                            />
                                                                                        </a>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table style="font-family: arial, helvetica, sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="overflow-wrap: break-word; word-break: break-word; padding: 10px; font-family: arial, helvetica, sans-serif;" align="left">
                                                                        <div style="line-height: 140%; text-align: center; word-wrap: break-word;max-width:90%;margin:auto;">
                                                                            <p>&nbsp;</p>
                                                                            <p><b>Witaj</b> '.$name.' <br /> <strong>w Klubie MOLTON every day</strong>'
                                                                            .'<p>Poniżej znajdziesz swój numer Karty Klubowej, który jednocześnie jest Twoim indywidualnym kodem rabatowym:</p>
                                                                            <p style="padding: 12px 0;"><span style="font-size: 20px;font-weight: 600;">' .$code.'</span></p>
                                                                            <p>Korzystaj z tego kodu podczas zakupów w naszych salonach stacjonarnych oraz online na stronie, by cieszyć się specjalnymi korzyściami i ofertami dostępnymi tylko dla członkiń klubu</p>
                                                                            <p>&nbsp;</p>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        
                                                        <table style="font-family: arial, helvetica, sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="overflow-wrap: break-word; word-break: break-word; padding: 10px; font-family: arial, helvetica, sans-serif;" align="left">
                                                                        <div align="center">
                                                                            <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0" style="border-spacing: 0; border-collapse: collapse; mso-table-lspace:0pt; mso-table-rspace:0pt;font-family:arial,helvetica,sans-serif;"><tr><td style="font-family:arial,helvetica,sans-serif;" align="center"><v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="http://api.edrone.me/email_click?d=aHR0cHM6Ly9tb2x0b24ucGwvbm93b3NjaS5odG1sP3V0bV90ZXJtPW51bGwmdXRtX2NhbXBhaWduPXByenl3cmFjYWpfa2xpZW50b3cmdXRtX21lZGl1bT1lbWFpbCZjX2lkPTkxNDA0NzIyJnV0bV9zb3VyY2U9ZWRyb25lJnV0bV9jb250ZW50PWVtYWlsX2NsaWNrfE1URXhPRE44T1RFME1EUTNNako4TVRVNU9UTTBmRFE1TXpNd04zd3hmREY4TWpBeU1pMHdPQzB3TkNBeE1Ub3lOam8xT0M0d2ZETXpPRFV4TXpVeE0zd3o=&sig=vSBqoe9uHDM4iWsPEaZ4MltgZcjoSNiShP1ku65kmR4=" style="height:41px; v-text-anchor:middle; width:700px;" arcsize="10%" stroke="f" fillcolor="#000000"><w:anchorlock/><center style="color:#FFFFFF;font-family:arial,helvetica,sans-serif;"><![endif]-->
                                                                            <a
                                                                                href="https://molton.pl/pl/parameters/tak-53.html"
                                                                                target="_blank"
                                                                                style="
                                                                                    box-sizing: border-box;
                                                                                    display: inline-block;
                                                                                    font-family: arial, helvetica, sans-serif;
                                                                                    text-decoration: none;
                                                                                    -webkit-text-size-adjust: none;
                                                                                    text-align: center;
                                                                                    color: #ffffff;
                                                                                    background-color: #000000;
                                                                                    border-radius: 40px;
                                                                                    -webkit-border-radius: 40px;
                                                                                    -moz-border-radius: 40px;
                                                                                    overflow-wrap: break-word;
                                                                                    word-break: break-word;
                                                                                    word-wrap: break-word;
                                                                                    mso-border-alt: none;
                                                                                "
                                                                            >
                                                                                <span style="display: block; padding: 15px 50px; line-height: 150%;">
                                                                                    <strong><span style="font-size: 14px; line-height: 21px;">Skorzystaj</span></strong>
                                                                                </span>
                                                                            </a>
                                                                            <!--[if mso]></center></v:roundrect></td></tr></table><![endif]-->
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table style="font-family: arial, helvetica, sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="overflow-wrap: break-word; word-break: break-word; padding: 0px; font-family: arial, helvetica, sans-serif;" align="left">
                                                                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td style="padding-right: 0px; padding-left: 0px;" align="center">
                                                                                        <img
                                                                                            align="center"
                                                                                            border="0"
                                                                                            src="https://moltonapp.org/img/Logo.png"
                                                                                            alt="Image"
                                                                                            title="Image"
                                                                                            style="
                                                                                                outline: none;
                                                                                                text-decoration: none;
                                                                                                -ms-interpolation-mode: bicubic;
                                                                                                clear: both;
                                                                                                display: inline-block !important;
                                                                                                border: none;
                                                                                                height: auto;
                                                                                                float: none;
                                                                                                width: 100%;
                                                                                                max-width: 720px;
                                                                                            "
                                                                                            width="720"
                                                                                        />
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table style="font-family: arial, helvetica, sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="overflow-wrap: break-word; word-break: break-word; padding: 10px; font-family: arial, helvetica, sans-serif;" align="left">
                                                                        <div align="center">
                                                                            <div style="display: table; max-width: 110px;">
                                                                                <!--[if (mso)|(IE)]><table width="110" cellpadding="0" cellspacing="0" border="0"><tr><td style="border-collapse:collapse;" align="center"><table width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse; mso-table-lspace: 0pt;mso-table-rspace: 0pt; width:110px;"><tr><![endif]-->
                                                                                <!--[if (mso)|(IE)]><td width="32" style="width:32px; padding-right: 5px;" valign="top"><![endif]-->
                                                                                <table
                                                                                    align="left"
                                                                                    border="0"
                                                                                    cellspacing="0"
                                                                                    cellpadding="0"
                                                                                    width="32"
                                                                                    height="32"
                                                                                    style="border-collapse: collapse; table-layout: fixed; border-spacing: 0; mso-table-lspace: 0pt; mso-table-rspace: 0pt; vertical-align: top; margin-right: 5px;"
                                                                                >
                                                                                    <tbody>
                                                                                        <tr style="vertical-align: top;">
                                                                                            <td align="left" valign="middle" style="word-break: break-word; border-collapse: collapse !important; vertical-align: top;">
                                                                                                <a
                                                                                                    href="https://www.facebook.com/Molton.Polska"
                                                                                                    title="Facebook"
                                                                                                    target="_blank"
                                                                                                >
                                                                                                    <img
                                                                                                        src="https://moltonapp.org/img/facebook.png"
                                                                                                        alt="Facebook"
                                                                                                        title="Facebook"
                                                                                                        width="32"
                                                                                                        style="
                                                                                                            outline: none;
                                                                                                            text-decoration: none;
                                                                                                            -ms-interpolation-mode: bicubic;
                                                                                                            clear: both;
                                                                                                            display: block !important;
                                                                                                            border: none;
                                                                                                            height: auto;
                                                                                                            float: none;
                                                                                                            max-width: 32px !important;
                                                                                                        "
                                                                                                    />
                                                                                                </a>
                                                                                            </td>
                                                                                        </tr>
                                                                                    </tbody>
                                                                                </table>
                                                                                <!--[if (mso)|(IE)]></td><![endif]-->
                                                                                <!--[if (mso)|(IE)]><td width="32" style="width:32px; padding-right: 5px;" valign="top"><![endif]-->
                                                                                <table
                                                                                    align="left"
                                                                                    border="0"
                                                                                    cellspacing="0"
                                                                                    cellpadding="0"
                                                                                    width="32"
                                                                                    height="32"
                                                                                    style="border-collapse: collapse; table-layout: fixed; border-spacing: 0; mso-table-lspace: 0pt; mso-table-rspace: 0pt; vertical-align: top; margin-right: 5px;"
                                                                                >
                                                                                    <tbody>
                                                                                        <tr style="vertical-align: top;">
                                                                                            <td align="left" valign="middle" style="word-break: break-word; border-collapse: collapse !important; vertical-align: top;">
                                                                                                <a
                                                                                                    href="https://www.instagram.com/moltonstyl/"
                                                                                                    title="Instagram"
                                                                                                    target="_blank"
                                                                                                >
                                                                                                    <img
                                                                                                        src="https://moltonapp.org/img/instagram.png"
                                                                                                        alt="Instagram"
                                                                                                        title="Instagram"
                                                                                                        width="32"
                                                                                                        style="
                                                                                                            outline: none;
                                                                                                            text-decoration: none;
                                                                                                            -ms-interpolation-mode: bicubic;
                                                                                                            clear: both;
                                                                                                            display: block !important;
                                                                                                            border: none;
                                                                                                            height: auto;
                                                                                                            float: none;
                                                                                                            max-width: 32px !important;
                                                                                                        "
                                                                                                    />
                                                                                                </a>
                                                                                            </td>
                                                                                        </tr>
                                                                                    </tbody>
                                                                                </table>
                                                                                <!--[if (mso)|(IE)]></td><![endif]-->
                                                                                <!--[if (mso)|(IE)]><td width="32" style="width:32px; padding-right: 0px;" valign="top"><![endif]-->
                                                                                <table
                                                                                    align="left"
                                                                                    border="0"
                                                                                    cellspacing="0"
                                                                                    cellpadding="0"
                                                                                    width="32"
                                                                                    height="32"
                                                                                    style="border-collapse: collapse; table-layout: fixed; border-spacing: 0; mso-table-lspace: 0pt; mso-table-rspace: 0pt; vertical-align: top; margin-right: 0px;"
                                                                                >
                                                                                    <tbody>
                                                                                        <tr style="vertical-align: top;">
                                                                                            <td align="left" valign="middle" style="word-break: break-word; border-collapse: collapse !important; vertical-align: top;">
                                                                                                <a
                                                                                                    href="https://www.youtube.com/channel/UCQ6ZSRaIjGObmsSkuP4w2Og"
                                                                                                    title="YouTube"
                                                                                                    target="_blank"
                                                                                                >
                                                                                                    <img
                                                                                                        src="https://moltonapp/img/youtube.png"
                                                                                                        alt="YouTube"
                                                                                                        title="YouTube"
                                                                                                        width="32"
                                                                                                        style="
                                                                                                            outline: none;
                                                                                                            text-decoration: none;
                                                                                                            -ms-interpolation-mode: bicubic;
                                                                                                            clear: both;
                                                                                                            display: block !important;
                                                                                                            border: none;
                                                                                                            height: auto;
                                                                                                            float: none;
                                                                                                            max-width: 32px !important;
                                                                                                        "
                                                                                                    />
                                                                                                </a>
                                                                                            </td>
                                                                                        </tr>
                                                                                    </tbody>
                                                                                </table>
                                                                                <!--[if (mso)|(IE)]></td><![endif]-->
                                                                                <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <!--[if (!mso)&(!IE)]><!-->
                                                    </div>
                                                    <!--<![endif]-->
                                                </div>
                                            </div>
                                            <!--[if (mso)|(IE)]></td><![endif]-->
                                            <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->
                                        </div>
                                    </div>
                                </div>
                                <!--[if (mso)|(IE)]></td></tr></table><![endif]-->
                            </td>
                        </tr>
                    </tbody>
                </table>
            ';

            $headers[] = 'Content-type: text/html; charset=utf-8';
            $headers[] = 'From:  <>';
            $headers[] = 'Cc: ';

            $success = mail($mail_user, "Zapis do klubu", $mail_body, implode("\r\n", $headers));
            if (!$success) {
                echo $errorMessage = error_get_last()['message'];
            } else {
                echo SUCCES;

                if(($_POST['register-shop'] == 'on')) {

                    $login = $_POST["login"];
                    $email = $_POST["mail"];
                    $firstname = $_POST["first-name"];
                    $lastname = $_POST["surname"];
                    $street = $_POST["street"];
                    $zipcode = $_POST["zip-code"];
                    $city = $_POST["city-register"];
                    $phone = $_POST["telephone"];
                    $birth = $_POST["birthday"];
            
                    require_once('vendor/autoload.php');
            
                    $client = new \GuzzleHttp\Client();
                
                    $response = $client->request('POST', 'https://molton.pl/api/admin/v3/clients/clients', [
                    'body' => '{"params":{"clients":[{"login":"'.$login.'","shops":[1],"firstname":"'.$firstname.'","lastname":"'.$lastname.'","email":"'.$email.'","street":"'.$street.'","zipcode":"'.$zipcode.'","city":"'.$city.'","phone":"'.$phone.'","birth_date":"'.$birth.'"}]}}',
                    'headers' => [
                        'X-API-KEY' => 'censored',
                        'accept' => 'application/json',
                        'content-type' => 'application/json',
                    ],
                    ]);
            
                    echo '<p style="text-align: center;">Utworzono użytkownika w sklepie internetowym</p>';
            
                } else {
                    //echo '<p>Zapis do sklepu internetowego nie udany</p>';
                }
            }
            
        } else {
            echo ISSET_MAIL;
        }

        // ################################################### NOW SEND To MOLTON #################################################################################
        if($checkMail == false) {
        
            if($_POST["terms"] == 'on') {
                $term_rodo = 1;
            }

            if($_POST["terms2"] == 'on') {
                $term_everyday_program = 1;
            }

            if(!empty($_POST["terms3"])) {
                if($_POST["terms3"] == 'on') {
                    $term_mail = 1;
                }
            } else {
                $term_mail = 0;
            }

            if(!empty($_POST["terms4"])) {
                if($_POST["terms4"] == 'on') {
                    $term_phone = 1;
                }
            } else {
                $term_phone = 0;
            }

            $mail2    = '
                Mail: '.$_POST["mail"].'</br>
                Imię i Nazwisko: '.$_POST["first-name"].' '.$_POST["surname"].'</br>
                Telefon: '.$_POST["telephone"].'</br>
                Kod rabatowy: '.$code.'</br>

                Sposób odbioru: '.$_POST["odbior"].'</br>

                Wysyłka do salonu: '.$_POST["salon"].'</br>

                Adres wysyłki: '.$_POST["adress"].'</br>
                Kod pocztowy wysyłki: '.$_POST["postcode"].'</br>
                Miasto wysyłki: '.$_POST["city"].'</br>

                Zgoda RODO i Polityka Prywatności: '.$term_rodo.'</br>
                Regulamin Programu lojalnościowego Everyday: '.$term_everyday_program.'</br>
                Zgoda przesyłania informacji handlowych za pomocą środków komunikacji elektronicznej: '.$term_mail.'</br>
                Zgoda na używanie telekomunikacyjnych urządzeń końcowych: '.$term_phone.'</br>
            ';

            $headers2[] = 'MIME-Version: 1.0';
            $headers2[] = 'Content-type: text/html; charset=utf-8';
            $headers2[] = 'From:  <>';
            $headers2[] = 'Cc: ';
            
            $success2 = mail('', "Zapis do klubu", $mail2, implode("\r\n", $headers2));
            $success3 = mail('', "Zapis do klubu", $mail2, implode("\r\n", $headers2));
            if (!$success2) {
                echo $errorMessage2 = error_get_last()['message'];
            }
        }

    } else {
        echo EMPTY_DATA;
    }