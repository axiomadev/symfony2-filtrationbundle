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
            'type'  => new FilterType(),
            'label' => 'Фильтры',
        ));
    }

    /**
     * {@inheritDoc}
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver)
    {
        $resolver->setDefaults(array(
            'data_class'         => 'Axioma\FiltrationBundle\Filter\FilterCollection',
            'cascade_validation' => true,
            'method'             => 'get',
            'csrf_protection'    => false,
            'attr'               => array(
                'class' => 'keep-custom-parameters clearfix',
            ),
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