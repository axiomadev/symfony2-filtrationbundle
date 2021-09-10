<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\MongoDB;


use Axioma\FiltrationBundle\Filter\AbstractTextFilter;
use Doctrine\MongoDB\Query\Builder;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;

/**
 * Class TextFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\MongoDB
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

        $text = preg_replace('/[^a-zа-я1-9\s]/iu', '', (string) $this->getValue());

        if (!empty($text)) {
            $text = '/' . $text . '/i';

            $queryBuilder
                ->field($this->getFieldName())
                ->equals(new \MongoRegex($text));
        }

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
