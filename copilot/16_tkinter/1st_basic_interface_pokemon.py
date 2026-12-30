import tkinter as tk

def iniciar_treinamento():
    print("Treinamento Pokemón iniciado!")

janela = tk.Tk()
janela.title("Pokemon XP")
janela.geometry("400x300")

botao = tk.Button(
    janela,
    text="Iniciar Treinamento",
    command= iniciar_treinamento
)

botao.pack()

janela.mainloop()