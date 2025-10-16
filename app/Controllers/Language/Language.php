<?php

namespace App\Controllers\Language;

use App\Controllers\Base\BaseController;

class Language extends BaseController
{
    public function switch($lang)
    {
        switch_lang($lang);
        return redirect()->back();
    }
}
