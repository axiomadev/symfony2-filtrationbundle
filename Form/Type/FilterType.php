<?php

namespace Axioma\FiltrationBundle\Form\Type;

use Axioma\FiltrationBundle\Filter\AbstractFilter;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

/**
 * Class FilterType
 * @package Axioma\FiltrationBundle\Form\Type
 */
class FilterType extends AbstractType
{
    /**
     * {@inheritDoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event) {
            /** @var \Axioma\FiltrationBundle\Filter\AbstractFilter $filter */
            $filter = $event->getData();
            $form = $event->getForm();

            if ($filter instanceof AbstractFilter && $filter->getHasForm()) {
                $form->add('title', 'hidden', array(
                    'disabled' => true,
                    'label'    => $filter->getTitle(),
                ));

                $this->doAppendFormFields($filter, $form);
            }
        });
    }

    /**
     * {@inheritDoc}
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver)
    {
        $resolver->setDefaults(array(
            'data_class' => 'Axioma\FiltrationBundle\Filter\AbstractFilter'
        ));
    }

    /**
     * {@inheritDoc}
     */
    public function getName()
    {
        return 'axioma_flr';
    }

    /**
     * Applies correct appendFormFields() function.
     *
     * @param AbstractFilter $filter
     * @param FormInterface  $form
     *
     * @return AbstractFilter
     * @throws \Exception
     */
    protected function doAppendFormFields(AbstractFilter $filter, FormInterface $form)
    {
        if (is_callable($filter->getAppendFormFieldsFunction())) {
            $reflectionParams = new \ReflectionFunction($filter->getAppendFormFieldsFunction());
            $reflectionParams = $reflectionParams->getParameters();

            if (count($reflectionParams) != 2) {
                throw new \Exception('You must pass two arguments: $abstractFilter (AbstractFilter), $form (FormInterface).');
            }

            if ($reflectionParams[0]->getClass()->getName() != 'Axioma\FiltrationBundle\Filter\AbstractFilter') {
                throw new \Exception('First argument must be instance of "Axioma\FiltrationBundle\Filter\AbstractFilter".');
            }

            call_user_func($filter->getAppendFormFieldsFunction(), $filter, $form);
        } else {
            $filter->appendFormFieldsToForm($form);
        }

        return $filter;
    }
}