<?php

class __Mustache_5a1141cd8ace4b78041f12025011b41c extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<p>';
        $value = $context->find('str');
        $buffer .= $this->sectionE7dc50ed11a1a62856835411f6e5be1f($context, $indent, $value);
        $buffer .= '</p>
';
        $value = $this->resolveValue($context->find('form'), $context);
        $buffer .= $indent . ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '<div class="container-fluid">
';
        $buffer .= $indent . '    <p>';
        $value = $context->find('str');
        $buffer .= $this->section1a3a92fb0c2fdaa10341d75cd02a70d1($context, $indent, $value);
        $buffer .= '</p>
';
        $buffer .= $indent . '    <div class="activities">
';
        if ($partial = $this->mustache->loadPartial('core_course/activityinstance')) {
            $buffer .= $partial->renderInternal($context, $indent . '        ');
        }
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function sectionE7dc50ed11a1a62856835411f6e5be1f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'modifybulkactions, completion';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'modifybulkactions, completion';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1a3a92fb0c2fdaa10341d75cd02a70d1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'affectedactivities, completion, {{activitiescount}}';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'affectedactivities, completion, ';
                $value = $this->resolveValue($context->find('activitiescount'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
