<?php

namespace Axioma\FiltrationBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;

/**
 * Class FilterCollectionType
 * @package Axioma\FiltrationBundle\Form\Type
 */
class FilterCollectionType extends AbstractType
{
    /**
     * {@inheritDoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->add($options['filter_collection_widget_name'], 'collection', array(
            'type'          => $options['form_type'],
            'label'         => $options['form_label'],
            'property_path' => 'filters',
        ));
    }

    /**
     * {@inheritDoc}
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver)
    {
        $resolver->setOptional(array('form_label', 'form_type', 'filter_collection_widget_name'));
        $resolver->setAllowedTypes(array(
            'form_label'                    => 'scalar',
            'form_type'                     => '\Symfony\Component\Form\AbstractType',
            'filter_collection_widget_name' => 'scalar',
        ));

        $resolver->setDefaults(array(
            'data_class'                    => 'Axioma\FiltrationBundle\Filter\FilterCollection',
            'cascade_validation'            => true,
            'method'                        => 'get',
            'csrf_protection'               => false,
            'attr'                          => array(
                'class' => 'axioma-filtration-form',
            ),
            // Optional options
            'form_label'                    => 'Фильтры',
            'form_type'                     => new FilterType(),
            'filter_collection_widget_name' => 'filters',
        ));
    }

    /**
     * {@inheritDoc}
     */
    public function getName()
    {
        return 'axioma_flr_col';
    }
}
