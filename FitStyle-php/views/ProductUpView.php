<?php
/*
FitStyle
*/
namespace app\views;
use mysqli;
class ProductUpView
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

            ?>
            <section>
                <div class="show">
                    <?php
                    $sql = /** @lang text */
                        "SELECT * FROM Product WHERE id BETWEEN 1 AND 12";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<div class="show-item">
                                    <a class="show-link" href="http://localhost/FitStyle_Dynamisch/index.php?page=Details&view=show#' . $row["id"] . '"><img id="' . $row["id"] . '" src="views/img/' . basename($row["url"]) . '" style="border-radius: 44px" alt="' . $row["title"] . '"><p>' . $row["title"] . '</p>
                                        <button class="details-button">Details</button>
                                        <button class="cart-button">Add to Cart</button></a>
                                </div>';
                        }
                    } else {
                        echo "Keine Produkte gefunden.";
                    }
                    ?>
                </div>
            </section>

            <img class="header-image-1" src="views/img/header2_homepage.png" alt="header-image-1">

            <section>
                <div class="show">
                    <?php
                    $sql = /** @lang text */
                        "SELECT * FROM Product WHERE id BETWEEN 16 AND 27";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<div class="show-item">
                                    <a class="show-link" href="http://localhost/FitStyle_Dynamisch/index.php?page=Details&view=show#' . $row["id"] . '"><img id="' . $row["id"] . '" src="views/img/' . basename($row["url"]) . '" style="border-radius: 44px" alt="' . $row["title"] . '"><p>' . $row["title"] . '</p>
                                        <button class="details-button">Details</button>
                                        <button class="cart-button">Add to Cart</button></a>
                                </div>';
                        }
                    } else {
                        echo "Keine Produkte gefunden.";
                    }
                    ?>
                </div>
            </section>
            <?php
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