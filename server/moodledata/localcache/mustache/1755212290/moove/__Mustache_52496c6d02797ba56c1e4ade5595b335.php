<?php

class __Mustache_52496c6d02797ba56c1e4ade5595b335 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<div class="container-fluid">
';
        $buffer .= $indent . '    <div class="row my-5 defaultactivitycompletion-header">
';
        $buffer .= $indent . '        <div class="col">
';
        $buffer .= $indent . '            ';
        $value = $context->find('issite');
        $buffer .= $this->sectionE485fb6006eda27462e0d9928b50e221($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '            ';
        $value = $context->find('issite');
        if (empty($value)) {
            
            $value = $context->find('str');
            $buffer .= $this->section78ebb28f426f51ec09feb41629ce55eb($context, $indent, $value);
        }
        $buffer .= '
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '    <div class="modules pt-3">
';
        $value = $context->find('modules');
        $buffer .= $this->sectionDe44fc312a1d043e3d047f02c83e5255($context, $indent, $value);
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function sectionFc0b9a6c5324954f342363356c320a93(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'defaultactivitycompletionsite, core_completion';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'defaultactivitycompletionsite, core_completion';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE485fb6006eda27462e0d9928b50e221(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '{{#str}}defaultactivitycompletionsite, core_completion{{/str}}';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $context->find('str');
                $buffer .= $this->sectionFc0b9a6c5324954f342363356c320a93($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section78ebb28f426f51ec09feb41629ce55eb(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'defaultactivitycompletioncourse, core_completion';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'defaultactivitycompletioncourse, core_completion';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionAa0668f42b1d5a3380ecda99a18fbe5a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        {{>core_course/activity_icon}}
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                if ($partial = $this->mustache->loadPartial('core_course/activity_icon')) {
                    $buffer .= $partial->renderInternal($context, $indent . '                        ');
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section4152a3985188512641ff1a0e2de6e03f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = ' expandcategory, core, {{formattedname}} ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= ' expandcategory, core, ';
                $value = $this->resolveValue($context->find('formattedname'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= ' ';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF6ff6290743abd5ce23673441c1c0b0b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = ' collapsecategory, core, {{formattedname}} ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= ' collapsecategory, core, ';
                $value = $this->resolveValue($context->find('formattedname'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= ' ';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionCb919ac872d14c0be153f11be2a99622(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            {{<core/local/collapsable_section}}
                {{$titlecontent}}
                    {{#activityicon}}
                        {{>core_course/activity_icon}}
                    {{/activityicon}}
                    <span class="activityname ms-3 mb-0">{{{formattedname}}}</span>
                {{/titlecontent}}
                {{$elementid}}activitycompletioncollapse-{{id}}{{/elementid}}
                {{$extraclasses}}defaultactivitycompletion-item{{/extraclasses}}
                {{$expandlabel}}
                    {{#str}} expandcategory, core, {{formattedname}} {{/str}}
                {{/expandlabel}}
                {{$collapselabel}}
                    {{#str}} collapsecategory, core, {{formattedname}} {{/str}}
                {{/collapselabel}}
                {{$extras}}
                    data-region="activitycompletion-{{name}}"
                {{/extras}}
                {{$sectioncontent}}
                    <hr>
                    <div class="py-3">{{{formhtml}}}</div>
                {{/sectioncontent}}
            {{/core/local/collapsable_section}}
            <hr>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            ';
                if ($parent = $this->mustache->loadPartial('core/local/collapsable_section')) {
                    $context->pushBlockContext(array(
                        'titlecontent' => array($this, 'blockC54b22345ea2e4c6ca67b8d970f5140d'),
                        'elementid' => array($this, 'blockEfbcde6be29bdad8d1cd15f58d724b65'),
                        'extraclasses' => array($this, 'blockB41d811832d07220c46f694a48c247d1'),
                        'expandlabel' => array($this, 'block17e99e93d9bd90b5cb21a24465ff0492'),
                        'collapselabel' => array($this, 'blockB7e06c2becf972f4a4355208922c69b3'),
                        'extras' => array($this, 'block93ef351b191807461e293abce62b0291'),
                        'sectioncontent' => array($this, 'block2dea682ab89d8f907229c370758d94dc'),
                    ));
                    $buffer .= $parent->renderInternal($context, $indent);
                    $context->popBlockContext();
                }
                $buffer .= $indent . '            <hr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionDe44fc312a1d043e3d047f02c83e5255(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            {{#canmanage}}
            {{<core/local/collapsable_section}}
                {{$titlecontent}}
                    {{#activityicon}}
                        {{>core_course/activity_icon}}
                    {{/activityicon}}
                    <span class="activityname ms-3 mb-0">{{{formattedname}}}</span>
                {{/titlecontent}}
                {{$elementid}}activitycompletioncollapse-{{id}}{{/elementid}}
                {{$extraclasses}}defaultactivitycompletion-item{{/extraclasses}}
                {{$expandlabel}}
                    {{#str}} expandcategory, core, {{formattedname}} {{/str}}
                {{/expandlabel}}
                {{$collapselabel}}
                    {{#str}} collapsecategory, core, {{formattedname}} {{/str}}
                {{/collapselabel}}
                {{$extras}}
                    data-region="activitycompletion-{{name}}"
                {{/extras}}
                {{$sectioncontent}}
                    <hr>
                    <div class="py-3">{{{formhtml}}}</div>
                {{/sectioncontent}}
            {{/core/local/collapsable_section}}
            <hr>
            {{/canmanage}}
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $context->find('canmanage');
                $buffer .= $this->sectionCb919ac872d14c0be153f11be2a99622($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    public function blockC54b22345ea2e4c6ca67b8d970f5140d($context)
    {
        $indent = $buffer = '';
        $value = $context->find('activityicon');
        $buffer .= $this->sectionAa0668f42b1d5a3380ecda99a18fbe5a($context, $indent, $value);
        $buffer .= '                    <span class="activityname ms-3 mb-0">';
        $value = $this->resolveValue($context->find('formattedname'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</span>
';
    
        return $buffer;
    }

    public function blockEfbcde6be29bdad8d1cd15f58d724b65($context)
    {
        $indent = $buffer = '';
        $buffer .= $indent . 'activitycompletioncollapse-';
        $value = $this->resolveValue($context->find('id'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
    
        return $buffer;
    }

    public function blockB41d811832d07220c46f694a48c247d1($context)
    {
        $indent = $buffer = '';
        $buffer .= 'defaultactivitycompletion-item';
    
        return $buffer;
    }

    public function block17e99e93d9bd90b5cb21a24465ff0492($context)
    {
        $indent = $buffer = '';
        $buffer .= '                    ';
        $value = $context->find('str');
        $buffer .= $this->section4152a3985188512641ff1a0e2de6e03f($context, $indent, $value);
        $buffer .= '
';
    
        return $buffer;
    }

    public function blockB7e06c2becf972f4a4355208922c69b3($context)
    {
        $indent = $buffer = '';
        $buffer .= $indent . '                    ';
        $value = $context->find('str');
        $buffer .= $this->sectionF6ff6290743abd5ce23673441c1c0b0b($context, $indent, $value);
        $buffer .= '
';
    
        return $buffer;
    }

    public function block93ef351b191807461e293abce62b0291($context)
    {
        $indent = $buffer = '';
        $buffer .= $indent . '                    data-region="activitycompletion-';
        $value = $this->resolveValue($context->find('name'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '"
';
    
        return $buffer;
    }

    public function block2dea682ab89d8f907229c370758d94dc($context)
    {
        $indent = $buffer = '';
        $buffer .= $indent . '                    <hr>
';
        $buffer .= $indent . '                    <div class="py-3">';
        $value = $this->resolveValue($context->find('formhtml'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</div>
';
    
        return $buffer;
    }
}
