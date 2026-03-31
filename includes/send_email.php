<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
require_once __DIR__ . '/../PHPMailer/src/Exception.php';

function setupMailer() {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'bookzza.store@gmail.com'; 
    $mail->Password = 'btbeahhvglbxqhgg';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom('bookzza.store@gmail.com', 'Bookza Archive');
    $mail->isHTML(true);
    return $mail;
}

function sendVerificationEmail($email, $code) {
    $mail = setupMailer();
    try {
        $mail->addAddress($email);
        $mail->Subject = '𓂀 Your Sacred Access Code';
        
        $mail->Body = "
        <div style='background: #000; padding: 20px; text-align: center; color: #fff;'>
            <div style='max-width: 450px; margin: auto; border: 1px solid #222; padding: 40px 20px; position: relative;'>
                <div style='position: absolute; top: 0; left: 0; width: 30px; height: 30px; border-top: 3px solid #c5a059; border-left: 3px solid #c5a059;'></div>
                <div style='position: absolute; bottom: 0; right: 0; width: 30px; height: 30px; border-bottom: 3px solid #c5a059; border-right: 3px solid #c5a059;'></div>
                
                <h1 style='color: #c5a059; font-family: serif; letter-spacing: 10px; margin: 0;'>BOOKZA</h1>
                <p style='font-size: 10px; color: #555; letter-spacing: 3px;'>THE GUARDIANS OF KNOWLEDGE</p>
                
                <div style='margin: 40px 0;'>
                    <p style='color: #888; font-size: 14px;'>Enter the sacred cipher to proceed:</p>
                    <h2 style='color: #fff; font-size: 42px; letter-spacing: 15px; margin: 20px 0; font-family: sans-serif;'>$code</h2>
                </div>
                
                <p style='font-size: 11px; color: #333;'>This seal expires at the next moon. Do not share.</p>
            </div>
        </div>";

        return $mail->send();
    } catch (Exception $e) { return false; }
}

function sendOrderEmail($email, $orderId, $cartItems, $total) {
    $mail = setupMailer();
    try {
        $mail->addAddress($email);
        $mail->Subject = "Artifacts Secured: Order #$orderId";

        $subtotal = 0;
        foreach ($cartItems as $item) { $subtotal += $item['price'] * $item['quantity']; }
        $discount = $_SESSION['promo_discount'] ?? 0;

        $itemsList = "";
        foreach ($cartItems as $item) {
            $itemsList .= "
                <div style='padding: 15px 0; border-bottom: 1px solid #111; overflow: hidden;'>
                    <span style='float: left; color: #eee; font-size: 14px;'>" . htmlspecialchars($item['title']) . " (x" . $item['quantity'] . ")</span>
                    <span style='float: right; color: #c5a059; font-size: 14px; font-weight: bold;'>" . number_format($item['price'] * $item['quantity'], 0) . " EGP</span>
                </div>";
        }

        $mail->Body = "
        <div style='background: #050505; padding: 15px; font-family: serif; color: #fff;'>
            <div style='max-width: 550px; margin: auto; background: #0a0a0a; border: 1px solid #1a1a1a; padding: 30px;'>
                
                <div style='text-align: center; border-bottom: 1px solid #c5a059; padding-bottom: 20px; margin-bottom: 30px;'>
                    <h1 style='color: #c5a059; letter-spacing: 5px; font-size: 24px; margin: 0;'>BOOKZA ARCHIVE</h1>
                    <p style='font-size: 9px; color: #444; letter-spacing: 3px;'>ORDER CONFIRMED & SEALED</p>
                </div>

                <p style='color: #888; font-size: 12px; margin-bottom: 20px;'>RECORD ID: <span style='color: #c5a059;'>#$orderId</span></p>

                <div style='margin-bottom: 30px;'>
                    $itemsList
                </div>

                <div style='background: #080808; padding: 20px; border-left: 3px solid #c5a059;'>
                    <div style='margin-bottom: 8px; font-size: 13px; color: #666;'>Subtotal: <span style='float: right; color: #bbb;'>" . number_format($subtotal, 0) . " EGP</span></div>";
                    
                    if ($discount > 0) {
                        $mail->Body .= "<div style='margin-bottom: 8px; font-size: 13px; color: #2ecc71;'>Royal Discount: <span style='float: right;'>- " . number_format($discount, 0) . " EGP</span></div>";
                    }

                    $mail->Body .= "
                    <div style='margin-top: 15px; padding-top: 15px; border-top: 1px solid #222;'>
                        <span style='font-size: 16px; font-weight: bold; color: #fff;'>TOTAL VALUE</span>
                        <span style='float: right; font-size: 22px; font-weight: bold; color: #c5a059;'>" . number_format($total, 0) . " EGP</span>
                    </div>
                </div>

                <div style='margin-top: 40px; text-align: center;'>
                    <p style='color: #444; font-size: 10px; line-height: 1.6;'>Artifacts will be dispatched soon.<br>Safe travels through the archive.</p>
                    <div style='margin-top: 20px; color: #c5a059; font-size: 20px;'>𓂀</div>
                </div>

            </div>
        </div>";

        return $mail->send();
    } catch (Exception $e) {
        throw new Exception($mail->ErrorInfo);
    }
}

function sendOrderStatusUpdate($email, $orderId, $newStatus) {
    $mail = setupMailer();
    try {
        $mail->addAddress($email);
        
        $statusColor = "#c5a059"; 
        $iconUrl = "https://cdn-icons-png.flaticon.com/512/1048/1048953.png"; 
        $messageBody = "Your order status has been updated to: " . strtoupper($newStatus);

        if($newStatus == 'accepted'){
            $iconUrl = "https://cdn-icons-png.flaticon.com/512/5610/5610944.png"; 
            $statusColor = "#2ecc71";
            $mail->Subject = "𓂀 Access Granted: Order #$orderId is Accepted";
            $messageBody = "The guardians have verified your request. Your ancient manuscripts are being prepared for their journey to your vault.";
        } elseif($newStatus == 'canceled'){
            $iconUrl = "https://cdn-icons-png.flaticon.com/512/6659/6659895.png"; 
            $statusColor = "#e74c3c";
            $mail->Subject = "⚠Order #$orderId: Archive Notification";
            $messageBody = "We regret to inform you that your request could not be fulfilled at this time. The order has been purged from the active queue.";
        }

        $mail->Body = "
        <div style='background: #050505; padding: 40px 20px; font-family: \"Cinzel\", serif; color: #ffffff; text-align: center;'>
            <div style='max-width: 550px; margin: auto; background: #0a0a0a; border: 1px solid rgba(197, 160, 89, 0.3); padding: 50px 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);'>
                
                <div style='margin-bottom: 40px;'>
                    <h1 style='color: #c5a059; letter-spacing: 8px; font-size: 26px; margin: 0; text-transform: uppercase;'>Bookza</h1>
                    <div style='width: 50px; height: 1px; background: #c5a059; margin: 10px auto;'></div>
                </div>

                <div style='margin-bottom: 30px;'>
                    <img src='$iconUrl' alt='Status Icon' style='width: 80px; height: 80px; filter: drop-shadow(0 0 5px rgba(197, 160, 89, 0.5));'>
                </div>

                <h2 style='color: #fff; font-size: 18px; letter-spacing: 3px; margin-bottom: 10px;'>MANIFEST EVOLUTION</h2>
                <p style='font-size: 11px; color: #555; letter-spacing: 4px; margin-bottom: 40px;'>TRACKING ID: <span style='color: #c5a059;'>#$orderId</span></p>
                
                <div style='background: rgba(197, 160, 89, 0.03); border: 1px solid rgba(197, 160, 89, 0.1); padding: 25px; margin-bottom: 35px; border-radius: 4px;'>
                    <span style='color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 2px;'>Current State</span><br>
                    <div style='color: $statusColor; font-size: 24px; font-weight: bold; letter-spacing: 5px; margin-top: 10px; text-transform: uppercase;'>$newStatus</div>
                </div>

                <p style='color: #aaa; font-size: 14px; line-height: 1.8; margin-bottom: 40px; font-family: sans-serif;'>$messageBody</p>

                <a href='bookza.rf.gd/pages/collection.php' 
                   style='background: #c5a059; color: #000; text-decoration: none; padding: 15px 35px; font-size: 12px; font-weight: bold; letter-spacing: 2px; border-radius: 50px; display: inline-block; transition: 0.3s;'>
                   VIEW YOUR COLLECTION
                </a>

                <div style='margin-top: 50px; border-top: 1px solid #1a1a1a; padding-top: 30px;'>
                    <p style='color: #444; font-size: 10px; letter-spacing: 1px;'>© 2026 BOOKZA ARCHIVE. ALL RIGHTS RESERVED.</p>
                    <div style='margin-top: 15px; color: #c5a059; font-size: 18px;'>𓂀</div>
                </div>
            </div>
        </div>";

        return $mail->send();
    } catch (Exception $e) { return false; }
}

function sendPromoCodeEmail($email, $promoCode, $value, $minOrder, $type) {
    $mail = setupMailer();
    try {
        $mail->addAddress($email);
        $mail->Subject = "𓂀 A Royal Gift from the Archive";

        if ($type == 'percent') {
            $displayValue = $value . "%";
            $typeText = "PERCENTAGE DISCOUNT";
            $subText = "off your total purchase";
        } else {
            $displayValue = number_format($value, 0) . " EGP";
            $typeText = "FIXED AMOUNT DISCOUNT";
            $subText = "deducted from your order";
        }

        $mail->Body = "
        <div style='background: #050505; padding: 40px 20px; font-family: serif; color: #ffffff; text-align: center;'>
            <div style='max-width: 550px; margin: auto; background: #0a0a0a; border: 1px solid #c5a059; padding: 50px 30px;'>
                
                <div style='text-align: center; margin-bottom: 30px;'>
                    <h1 style='color: #c5a059; letter-spacing: 8px; font-size: 28px; margin: 0;'>BOOKZA</h1>
                    <p style='font-size: 10px; color: #666; letter-spacing: 4px;'>EXCLUSIVE ACCESS</p>
                </div>

                <div style='margin: 40px 0;'>
                    <span style='color: #c5a059; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; border: 1px solid #c5a059; padding: 4px 10px;'>
                        $typeText
                    </span>

                    <div style='margin: 25px 0; padding: 25px; border: 1px dashed rgba(197, 160, 89, 0.3); background: rgba(197, 160, 89, 0.05);'>
                        <span style='color: #888; font-size: 11px; display: block; margin-bottom: 10px;'>YOUR CIPHER:</span>
                        <h2 style='color: #fff; font-size: 40px; letter-spacing: 12px; margin: 0; font-family: sans-serif;'>$promoCode</h2>
                    </div>

                    <p style='color: #c5a059; font-size: 26px; font-weight: bold; margin: 0;'>$displayValue $subText</p>
                    <p style='color: #555; font-size: 12px; margin-top: 15px;'>Valid on orders above $minOrder EGP</p>
                </div>

                <a href='http://bookza.rf.gd' style='background: #c5a059; color: #000; text-decoration: none; padding: 15px 35px; font-size: 12px; font-weight: bold; letter-spacing: 2px; display: inline-block;'>RECLAIM KNOWLEDGE</a>

                <div style='margin-top: 40px; border-top: 1px solid #1a1a1a; padding-top: 20px;'>
                    <p style='color: #444; font-size: 10px;'>© 2026 BOOKZA ARCHIVE. 𓂀</p>
                </div>
            </div>
        </div>";

        return $mail->send();
    } catch (Exception $e) { return false; }
}