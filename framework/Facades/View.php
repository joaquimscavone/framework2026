<?php

namespace Fmk\Facades;

use Exception;
use stdClass;

class View extends Component
{
    protected $view;
    protected $template = null;
    protected $data;

    protected static $template_default = null;

    public function __construct($view_name, array $data = [])
    {
        $this->view = $view_name;
        $this->data = $data;
        if(self::$template_default){
            $this->setTemplate(self::$template_default);
        }
    }

    public function render(array $data = [])
    {
        $data = array_merge($this->data, $data);
        if ($this->template) {
            return $this->renderTemplate($data);
        }
        $view_path = view_path($this->view);
        if (file_exists($view_path)) {
            return $this->getContentViewFile($view_path, $data);
        }
        throw new Exception("A view $view_path Não foi encontrada!");

    }

    protected function renderTemplate(array $data)
    {
        $template_path = template_path($this->template);
        if (file_exists($template_path)) {
            $view = clone ($this);
            $view->template = null;
            $template = new stdClass();
            return $this->getContentViewFile(
                $template_path,
                array_merge($data, [
                    'view' => $view->render(
                        array_merge(
                            $data,
                            ['template' => &$template]
                        )
                    ),
                    'template' => $template
                ])
            );
        }
        throw new Exception("O template $template_path não foi encontrado!");
    }
    public function setTemplate($template_name)
    {
        $this->template = $template_name;
        return $this;
    }

    public static function setTemplateDefault($template_name){
        self::$template_default = $template_name;
    }

}