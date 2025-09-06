<?php
include_once '../model/DAOCategories.php';

$dao = new DAOCategories();
$result = null;

if ($_SERVER["REQUEST_METHOD"]=='POST') {
    if (isset($_POST['key'])) {
        $key = $_POST["key"];
        switch($key){
            case 'getTabla':
                $categories = $dao->getAll();
                // Renderizamos tabla aquí
                $html = "<table class='table table-striped'>";
                $html .= "<thead><tr>
                            <th>CategoryID</th>
                            <th>CategoryName</th>
                            <th>Description</th>
                          </tr></thead><tbody>";
                foreach ($categories as $cat) {
                    $html .= "<tr>";
                    $html .= "<td>" . htmlspecialchars($cat->getCategoryID()) . "</td>";
                    $html .= "<td>" . htmlspecialchars($cat->getCategoryName()) . "</td>";
                    $html .= "<td>" . htmlspecialchars($cat->getDescription()) . "</td>";
                    $html .= "</tr>";
                }
                $html .= "</tbody></table>";
                $result = $html;
            break;
        }
    }
}

echo $result;
