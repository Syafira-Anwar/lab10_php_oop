<?php
class Form
{
    private $fields = [];

    public function __construct(private $submit = "Simpan") {}

    public function addField($name, $label, $type = "text", $value = "")
    {
        $this->fields[] = compact("name", "label", "type", "value");
    }

    public function displayForm()
    {
        echo '<form method="post">';
        foreach ($this->fields as $f) {
            $v = htmlspecialchars($f["value"], ENT_QUOTES, "UTF-8");
            echo "<label>{$f['label']}</label>";
            echo $f["type"] === "textarea"
                ? "<textarea name=\"{$f['name']}\" rows=\"6\" required>$v</textarea>"
                : "<input type=\"{$f['type']}\" name=\"{$f['name']}\" value=\"$v\" required>";
        }
        echo "<button type=\"submit\">{$this->submit}</button></form>";
    }
}
