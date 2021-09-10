<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractTextFilter;
use Axioma\FiltrationBundle\Filter\Sphinx\SphinxFilteringInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;

/**
 * Class TextFilter
 * @package Axioma\FiltrationBundle\Filter\Sphinx\API
 */
class TextFilter extends AbstractTextFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($sphinxClient)
    {
        if (!($sphinxClient instanceof SphinxFilteringInterface)) {
            throw new \Exception();
        }

        /** @var string $text */
        $text = preg_replace('/[^a-zа-я1-9\s]/iu', '', (string)$this->getValue());

        if (!empty($text)) {
            $sphinxClient->addQuery($text);
        }

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function setInheritedData($item)
    {
        $this->setValue($item->getValue());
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
