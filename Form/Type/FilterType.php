<?php

namespace Axioma\FiltrationBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

class FilterType extends AbstractType
{
    /**
     * {@inheritDoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->addEventListener(FormEvents::PRE_SET_DATA, function(FormEvent $event){
            /** @var \AbcAgro\CatalogBundle\Filter\AbstractFilter $filter */
            $filter = $event->getData();
            $form = $event->getForm();

            if ($filter) {
                $form->add('title', 'hidden', array(
                    'disabled' => true,
                    'label'    => $filter->getTitle(),
                ));
                $filter->appendFormFieldsToForm($form);
            }
        });
    }

    /**
     * {@inheritDoc}
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver)
    {
        $resolver->setDefaults(array(
            'data_class' => 'AbcAgro\CatalogBundle\Filter\AbstractFilter',
        ));
    }

    /**
     * {@inheritDoc}
     */
    public function getName()
    {
        return 'catalog_filter';
    }
}