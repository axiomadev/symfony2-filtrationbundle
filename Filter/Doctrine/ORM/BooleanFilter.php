<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\AbstractBooleanFilter;
use Doctrine\ORM\QueryBuilder as Builder;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormInterface;

/**
 * Class BooleanFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\ORM
 */
class BooleanFilter extends AbstractBooleanFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($queryBuilder)
    {
        if (!($queryBuilder instanceof Builder)) {
            throw new \Exception();
        }

        if (null !== $this->getValue()) {
            $queryBuilder
                ->where(sprintf('%s = :boolean', $this->getFieldName()))
                ->setParameter('boolean', $this->getValue(), \PDO::PARAM_BOOL);
        }

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add('value', ChoiceType::class, array(
            'label' => $this->getTitle(),
            'expanded' => true,
            'required' => false,
            'empty_data' => false,
            'choices' => array(
                1 => 'Да',
                0 => 'Нет',
            ),
        ));
    }

    /**
     * {@inheritDoc}
     */
    public function getFormViewOptions()
    {
        return array(
            'inline' => true,
        );
    }
}
