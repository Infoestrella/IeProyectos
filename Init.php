<?php

namespace FacturaScripts\Plugins\IeProyectos;

use FacturaScripts\Core\Template\InitClass;

class Init extends InitClass
{
    public function init(): void
    {
        $this->loadExtension(new Extension\Controller\EditProyecto());
    }

    public function update(): void
    {
    }

    public function uninstall(): void
    {
    }
}
