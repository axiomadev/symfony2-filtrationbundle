<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\MongoDB;

use Axioma\FiltrationBundle\Filter\AbstractMultipleChoiceFilter;
use Doctrine\MongoDB\Query\Builder;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormInterface;

/**
 * Class MultipleChoiceFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\MongoDB
 */
class MultipleChoiceFilter extends AbstractMultipleChoiceFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($queryBuilder)
    {
        if (!($queryBuilder instanceof Builder)) {
            throw new \Exception();
        }

        if (count($this->getValues()) > 0) {
            $queryBuilder->field($this->getFieldName())->in($this->getValues());
        }

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add($this->valuePropName, ChoiceType::class, array_merge(array(
            'choices'       => $this->getChoices(),
            'expanded'      => true,
            'multiple'      => true,
            'label'         => $this->getTitle(),
            'required'      => false,
            'property_path' => 'values',
        ), $this->getFormOptions()));
    }

    /**
     * {@inheritDoc}
     */
    public function getFormWidgetAbstractHeight()
    {
        $formOptions = array_merge(array(
            'expanded' => true,
            'multiple' => true,
        ), $this->getFormOptions());

        if (!$formOptions['multiple']) {
            return 1;
        } elseif (!$formOptions['expanded']) {
            return 5;
        }

        return sizeof($this->choices);
    }
}
