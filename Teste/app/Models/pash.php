<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pash extends Model
{
    use HasFactory;
}
import pygame
import sys

# Inicializa o Pygame
pygame.init()

# Definir o tamanho da tela
LARGURA_TELA = 800
ALTURA_TELA = 600
tela = pygame.display.set_mode((LARGURA_TELA, ALTURA_TELA))
pygame.display.set_caption("Dungeon - Fase 1")

# Definir cores
BRANCO = (255, 255, 255)
PRETO = (0, 0, 0)
CINZA = (169, 169, 169)
AZUL = (0, 0, 255)
VERMELHO = (255, 0, 0)
LARANJA = (255, 165, 0)

# Definir o tamanho dos blocos
TAMANHO_BLOCO = 40

# Classe para criar um bloco do cenário
class Bloco:
    def __init__(self, x, y, tipo):
        self.x = x
        self.y = y
        self.tipo = tipo  # Pode ser 'parede', 'agua', 'canhao', 'porta', etc.

    def desenhar(self, tela):
        if self.tipo == 'parede':
            pygame.draw.rect(tela, CINZA, (self.x, self.y, TAMANHO_BLOCO, TAMANHO_BLOCO))
        elif self.tipo == 'agua':
            pygame.draw.rect(tela, AZUL, (self.x, self.y, TAMANHO_BLOCO, TAMANHO_BLOCO))
        elif self.tipo == 'canhao':
            pygame.draw.circle(tela, PRETO, (self.x + TAMANHO_BLOCO // 2, self.y + TAMANHO_BLOCO // 2), TAMANHO_BLOCO // 4)
        elif self.tipo == 'porta':
            pygame.draw.rect(tela, VERMELHO, (self.x, self.y, TAMANHO_BLOCO, TAMANHO_BLOCO))

# Função para criar a fase
def criar_fase():
    blocos = []

    # Criando a parede ao redor
    for i in range(0, LARGURA_TELA, TAMANHO_BLOCO):
        for j in range(0, ALTURA_TELA, TAMANHO_BLOCO):
            if i == 0 or j == 0 or i == LARGURA_TELA - TAMANHO_BLOCO or j == ALTURA_TELA - TAMANHO_BLOCO:
                tipo = 'parede'
            else:
                tipo = 'vazio'

            # Criando blocos específicos para itens e armadilhas
            if i == 200 and j == 100:
                tipo = 'agua'
            if i == 400 and j == 200:
                tipo = 'canhao'
            if i == 600 and j == 400:
                tipo = 'porta'
            
            blocos.append(Bloco(i, j, tipo))

    return blocos

# Função principal do jogo
def main():
    blocos = criar_fase()

    # Loop principal do jogo
    rodando = True
    while rodando:
        for evento in pygame.event.get():
            if evento.type == pygame.QUIT:
                rodando = False

        # Preencher a tela com a cor de fundo
        tela.fill(PRETO)

        # Desenhar todos os blocos
        for bloco in blocos:
            bloco.desenhar(tela)

        # Atualizar a tela
        pygame.display.flip()

    # Finalizar o Pygame
    pygame.quit()
    sys.exit()

# Executar o jogo
if __name__ == "__main__":
    main()
 