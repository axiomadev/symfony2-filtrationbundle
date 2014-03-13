<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\AbstractDateFilter;
use Doctrine\ORM\QueryBuilder as Builder;
use Symfony\Component\Form\FormInterface;

/**
 * Class DateFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\ORM
 */
class DateFilter extends AbstractDateFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($queryBuilder)
    {
        if (!($queryBuilder instanceof Builder)) {
            throw new \Exception();
        }

        // todo: implement orm filtration

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add('fromValue', 'date', array(
            'label'    => 'от',
            'widget'   => 'single_text',
            'format'   => 'dd/MM/yyyy',
            'required' => false,
            'attr'     => array(
                'class' => 'date-from',
            ),
        ));
        $form->add('toValue', 'date', array(
            'label'    => 'до',
            'widget'   => 'single_text',
            'format'   => 'dd/MM/yyyy',
            'required' => false,
            'attr'     => array(
                'class' => 'date-till',
            ),
        ));
    }
}