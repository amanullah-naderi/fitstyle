<?php
/*
FitStyle
*/
namespace app\views;
use mysqli;
class ProductDownView
{
    public function show(): void
    {
        $servername = "localhost";
        $username = "FitStyle";
        $password = "123456";
        $dbname = "FitStyle";

        try {
            $conn = new mysqli($servername, $username, $password, $dbname);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $sqlNewStyle = /** @lang text */
                "SELECT * FROM Product WHERE id BETWEEN 28 AND 30";
            $resultNewStyle = $conn->query($sqlNewStyle);

            $sqlBestseller = /** @lang text */
                "SELECT id, title FROM Product WHERE id BETWEEN 31 AND 37";
            $resultBestseller = $conn->query($sqlBestseller);

            if ($resultNewStyle->num_rows > 0) {
                echo '<section class="text-link">';
                echo '    <h3 id="new-style" style="font-size:34px; font-family:GOOD, ui-serif !important; padding-top: 39px"><strong>NEW-STYLE</strong></h3>';
                echo '    <div>';
                while ($row = $resultNewStyle->fetch_assoc()) {
                    echo '      <div class="top-' . $row["id"] . '">
                            <h3>' . $row["title"] . '</h3>
                            <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Details&view=show#' . $row["id"] . '"><img src="views/img/' . basename($row["url"]) . '" style="width:60%; border-radius: 99px" alt="slide' . $row["id"] . '">
                                <button class="details-button">Details</button></a>
                             <a href="http://localhost/FitStyle_Dynamisch/index.php?page=Payment&view=show#"><button class="details-button">Checkout</button></a>
                        </div>';
                }
                echo '    </div>';
                echo '</section>';
            } else {
                echo "Keine Produkte gefunden.";
            }

            if ($resultBestseller->num_rows > 0) {
                echo '<section class="text-link">';
                echo '    <h3 id="bestseller" style="font-size:34px; font-family:GOOD, ui-serif !important"><strong>BESTSELLER</strong></h3>';
                echo '    <div>';
                while ($row = $resultBestseller->fetch_assoc()) {
                    echo '      <div class="responsive">
                            <div class="gallery">
                                <a target="_blank" href="http://localhost/FitStyle_Dynamisch/index.php?page=Details&view=show#' . $row["id"] . '">
                                    <img id="' . $row["id"] . '" src="views/img/' . $row["id"] . '.jpg" alt="slide' . $row["id"] . '" width="300" height="200" style="border-radius: 44px">
                                    <div class="desc"><p>' . $row["title"] . '</p></div>
                                    <button class="details-button">Details</button>
                                    <button class="cart-button">Add to Cart</button></a>
                            </div>
                        </div>';
                }
                echo '    </div>';
                echo '</section>';
            } else {
                echo "Keine Produkte gefunden.";
            }
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        } finally {

            if (isset($conn)) {
                $conn->close();
            }
        }
    }
}
//