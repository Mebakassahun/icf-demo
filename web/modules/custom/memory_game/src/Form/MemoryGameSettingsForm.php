<?php

namespace Drupal\memory_game\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

final class MemoryGameSettingsForm extends ConfigFormBase {

  public function getFormId(): string {
    return 'memory_game_settings_form';
  }

  protected function getEditableConfigNames(): array {
    return ['memory_game.settings'];
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $config = $this->config('memory_game.settings');

    $form['items'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Items'),
      '#description' => $this->t('Enter one item per line'),
      '#default_value' => implode("\n", $config->get('items') ?? []),
    ];

    return parent::buildForm($form, $form_state);
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $raw = $form_state->getValue('items');

    $items = explode("\n", $raw) ?: [];
    $items = array_values(array_filter(array_map('trim', $items)));

    $this->configFactory->getEditable('memory_game.settings')
      ->set('items', $items)
      ->save();

    parent::submitForm($form, $form_state);
  }

}
