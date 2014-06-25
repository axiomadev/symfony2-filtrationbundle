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
        $builder->add('filters', 'collection', array(
            'type'  => $options['form_type'],
            'label' => $options['form_label'],
        ));
    }

    /**
     * {@inheritDoc}
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver)
    {
        $resolver->setOptional(array('form_label', 'form_type'));
        $resolver->setAllowedTypes(array(
            'form_label' => 'scalar',
            'form_type'  => '\Symfony\Component\Form\AbstractType'
        ));

        $resolver->setDefaults(array(
            'data_class'         => 'Axioma\FiltrationBundle\Filter\FilterCollection',
            'cascade_validation' => true,
            'method'             => 'get',
            'csrf_protection'    => false,
            'attr'               => array(
                'class' => 'axioma-filtration-form',
            ),

            // Optional options
            'form_label'         => 'Фильтры',
            'form_type'          => new FilterType()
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