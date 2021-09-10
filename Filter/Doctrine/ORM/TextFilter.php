<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\AbstractTextFilter;
use Doctrine\ORM\QueryBuilder as Builder;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;

/**
 * Class TextFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\ORM
 */
class TextFilter extends AbstractTextFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($queryBuilder)
    {
        if (!($queryBuilder instanceof Builder)) {
            throw new \Exception();
        }

        $queryBuilder
            ->where(sprintf('%s = :text', $this->getFieldName()))
            ->setParameter('text', $this->getValue(), \PDO::PARAM_STR);

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add($this->valuePropName, TextType::class, array(
            'label'         => $this->getTitle(),
            'required'      => false,
            'property_path' => 'value',
        ));
    }
}
