<?php

class __Mustache_796a07f772c7cf6c00a5a8b42e5df06e extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<div class="d-flex align-items-center">
';
        $buffer .= $indent . '    <h5>';
        $value = $context->find('str');
        $buffer .= $this->sectionF6a0888e6e856c2094bfe7c6f355b257($context, $indent, $value);
        $buffer .= '</h5>
';
        $buffer .= $indent . '    <button data-action="switch-question-bank" type="button" class="btn btn-secondary ms-auto mb-2" id="switch-question-bank">';
        $value = $context->find('str');
        $buffer .= $this->section69f3478e2a619f923c2b350a3a37f07c($context, $indent, $value);
        $buffer .= '</button>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function sectionF6a0888e6e856c2094bfe7c6f355b257(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'currentbank, mod_quiz, {{currentbank}} ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'currentbank, mod_quiz, ';
                $value = $this->resolveValue($context->find('currentbank'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= ' ';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section69f3478e2a619f923c2b350a3a37f07c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'switchbank, core_question';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'switchbank, core_question';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
